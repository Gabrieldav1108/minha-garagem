import { useForm } from '@inertiajs/react';
import type { ChangeEvent, SyntheticEvent } from 'react';
import { useState } from 'react';
import Field from '@/components/field';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { resizePhoto } from '@/lib/resize-photo';
import { update } from '@/routes/cars';
import type { Car } from '@/types';

function CarForm({ car, onSaved }: { car: Car; onSaved: () => void }) {
    const [resizing, setResizing] = useState(false);
    const form = useForm({
        nickname: car.nickname ?? '',
        plate: car.plate ?? '',
        color: car.color ?? '',
        mileage: car.mileage?.toString() ?? '',
        photo: null as File | null,
        remove_photo: false,
    });

    const selectPhoto = async (event: ChangeEvent<HTMLInputElement>) => {
        const file = event.target.files?.[0];

        form.clearErrors('photo');
        form.setData('photo', null);

        if (!file) {
            return;
        }

        setResizing(true);

        try {
            form.setData('photo', await resizePhoto(file));
        } catch {
            form.setError(
                'photo',
                'Não foi possível abrir esta imagem. Use JPG, PNG ou WebP.',
            );
        } finally {
            setResizing(false);
        }
    };

    const submit = (event: SyntheticEvent) => {
        event.preventDefault();
        // O PHP só lê arquivos em POST, por isso o PATCH vai em _method.
        form.transform((data) => ({
            ...data,
            remove_photo: data.remove_photo ? 1 : 0,
            _method: 'patch',
        }));
        form.post(update.url(car.id), {
            preserveScroll: true,
            forceFormData: true,
            only: ['car', 'items'],
            onSuccess: onSaved,
        });
    };

    return (
        <form onSubmit={submit} className="grid gap-5 sm:grid-cols-2">
            <Field
                id="nickname"
                label="Apelido"
                error={form.errors.nickname}
                className="sm:col-span-2"
            >
                <Input
                    id="nickname"
                    value={form.data.nickname}
                    onChange={(e) => form.setData('nickname', e.target.value)}
                    maxLength={60}
                    autoComplete="off"
                />
            </Field>
            <Field id="plate" label="Placa" error={form.errors.plate}>
                <Input
                    id="plate"
                    value={form.data.plate}
                    onChange={(e) => form.setData('plate', e.target.value)}
                    maxLength={8}
                    className="uppercase"
                    autoComplete="off"
                />
            </Field>
            <Field id="color" label="Cor" error={form.errors.color}>
                <Input
                    id="color"
                    value={form.data.color}
                    onChange={(e) => form.setData('color', e.target.value)}
                    maxLength={40}
                    autoComplete="off"
                />
            </Field>
            <Field
                id="mileage"
                label="Quilometragem"
                error={form.errors.mileage}
                className="sm:col-span-2"
            >
                <Input
                    id="mileage"
                    type="number"
                    min={0}
                    value={form.data.mileage}
                    onChange={(e) => form.setData('mileage', e.target.value)}
                />
            </Field>
            <Field
                id="photo"
                label={car.photo_url ? 'Trocar foto' : 'Foto'}
                error={form.errors.photo}
                className="sm:col-span-2"
            >
                <Input
                    id="photo"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    onChange={(e) => void selectPhoto(e)}
                    className="py-2.5"
                />
            </Field>
            {car.photo_url && !form.data.photo && (
                <Label className="flex min-h-11 items-center gap-3 sm:col-span-2">
                    <Checkbox
                        checked={form.data.remove_photo}
                        onCheckedChange={(checked) =>
                            form.setData('remove_photo', checked === true)
                        }
                    />
                    Remover a foto atual
                </Label>
            )}
            <Button
                type="submit"
                size="lg"
                disabled={form.processing || resizing}
                className="sm:col-span-2"
            >
                {resizing ? 'Preparando foto…' : 'Salvar dados'}
            </Button>
        </form>
    );
}

export default function CarDialog({ car }: { car: Car }) {
    const [open, setOpen] = useState(false);

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <DialogTrigger asChild>
                <Button variant="secondary" className="w-full">
                    Editar dados
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogTitle>Dados do carro</DialogTitle>
                <DialogDescription>
                    Todos os campos são opcionais.
                </DialogDescription>
                <CarForm car={car} onSaved={() => setOpen(false)} />
            </DialogContent>
        </Dialog>
    );
}
