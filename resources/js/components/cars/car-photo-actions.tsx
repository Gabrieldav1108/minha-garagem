import { Camera, Pencil } from 'lucide-react';
import type { ChangeEvent } from 'react';
import { useRef, useState } from 'react';
import ConfirmDelete from '@/components/confirm-delete';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { usePhotoUpload } from '@/hooks/use-photo-upload';
import { destroy } from '@/routes/cars/photos';
import type { CarPhoto } from '@/types';

type Props = {
    carId: number;
    photoCount: number;
    maxPhotos: number;
    current?: CarPhoto;
};

export default function CarPhotoActions({
    carId,
    photoCount,
    maxPhotos,
    current,
}: Props) {
    const input = useRef<HTMLInputElement>(null);
    const { send, progress, error } = usePhotoUpload(carId);
    const [editing, setEditing] = useState(false);
    const sending = progress !== null;
    const available = maxPhotos - photoCount;
    const locked = photoCount > 0 && !editing && !sending;

    const select = (event: ChangeEvent<HTMLInputElement>) => {
        const files = Array.from(event.target.files ?? []);
        event.target.value = '';

        if (files.length === 0) {
            return;
        }

        setEditing(false);
        void send(
            files.slice(0, available),
            files.length > available
                ? `Cada carro pode ter no máximo ${maxPhotos} fotos. As que passaram do limite não foram enviadas.`
                : null,
        );
    };

    return (
        <div className="mt-6">
            <input
                ref={input}
                type="file"
                multiple
                accept="image/jpeg,image/png,image/webp"
                aria-label="Fotos do carro"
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
                        Editar fotos
                    </Button>
                ) : (
                    <Button
                        type="button"
                        variant="outline"
                        disabled={sending || available <= 0}
                        onClick={() => input.current?.click()}
                    >
                        <Camera />
                        {progress
                            ? `Enviando ${progress.current} de ${progress.total}… ${progress.percentage}%`
                            : available > 0
                              ? 'Adicionar fotos'
                              : `Limite de ${maxPhotos} fotos`}
                    </Button>
                )}
                {current && editing && !sending && (
                    <>
                        <ConfirmDelete
                            key={current.id}
                            url={destroy.url([carId, current.id])}
                            action="Remover esta foto"
                            title="Remover a foto que está aparecendo?"
                            description="As outras fotos do carro continuam salvas."
                        />
                        <Button
                            type="button"
                            variant="ghost"
                            onClick={() => setEditing(false)}
                        >
                            Concluir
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
