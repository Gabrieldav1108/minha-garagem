import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useState } from 'react';
import Field from '@/components/field';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { update } from '@/routes/cars';
import type { Car } from '@/types';

function CarForm({ car, onSaved }: { car: Car; onSaved: () => void }) {
    const form = useForm({
        nickname: car.nickname ?? '',
        plate: car.plate ?? '',
        color: car.color ?? '',
        mileage: car.mileage?.toString() ?? '',
    });

    const submit = (event: SyntheticEvent) => {
        event.preventDefault();
        form.patch(update.url(car.id), {
            preserveScroll: true,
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
            <Button
                type="submit"
                size="lg"
                disabled={form.processing}
                className="sm:col-span-2"
            >
                Salvar dados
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
