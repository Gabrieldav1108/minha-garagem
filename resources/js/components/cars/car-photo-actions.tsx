import { Camera, Pencil } from 'lucide-react';
import type { ChangeEvent } from 'react';
import { useRef, useState } from 'react';
import ConfirmDelete from '@/components/confirm-delete';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { usePhotoUpload } from '@/hooks/use-photo-upload';
import { destroy } from '@/routes/cars/photo';
import type { Car } from '@/types';

export default function CarPhotoActions({ car }: { car: Car }) {
    const input = useRef<HTMLInputElement>(null);
    const { send, progress, error } = usePhotoUpload(car.id);
    const [editing, setEditing] = useState(false);
    const sending = progress !== null;
    const locked = car.photo_url !== null && !editing && !sending;

    const select = (event: ChangeEvent<HTMLInputElement>) => {
        const file = event.target.files?.[0];
        event.target.value = '';

        if (file) {
            setEditing(false);
            void send(file);
        }
    };

    return (
        <div className="mt-6">
            <input
                ref={input}
                type="file"
                accept="image/jpeg,image/png,image/webp"
                aria-label="Foto do carro"
                className="hidden"
                onChange={select}
            />
            <div className="flex flex-wrap gap-2">
                {locked ? (
                    <Button
                        type="button"
                        variant="outline"
                        onClick={() => setEditing(true)}
                    >
                        <Pencil />
                        Editar foto
                    </Button>
                ) : (
                    <Button
                        type="button"
                        variant="outline"
                        disabled={sending}
                        onClick={() => input.current?.click()}
                    >
                        <Camera />
                        {sending
                            ? `Enviando… ${progress}%`
                            : car.photo_url
                              ? 'Trocar foto'
                              : 'Adicionar foto'}
                    </Button>
                )}
                {car.photo_url && editing && (
                    <>
                        <ConfirmDelete
                            url={destroy.url(car.id)}
                            action="Remover foto"
                            title="Remover a foto do carro?"
                            description="O desenho do carro volta a aparecer no lugar dela."
                        />
                        <Button
                            type="button"
                            variant="ghost"
                            onClick={() => setEditing(false)}
                        >
                            Cancelar
                        </Button>
                    </>
                )}
            </div>
            <InputError
                message={error ?? undefined}
                role="alert"
                className="mt-2"
            />
        </div>
    );
}
