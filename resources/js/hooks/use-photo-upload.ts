import { router, useHttp } from '@inertiajs/react';
import { useState } from 'react';
import { resizePhoto } from '@/lib/resize-photo';
import { store, upload } from '@/routes/cars/photo';

type SignedUpload = {
    path: string;
    url: string;
    headers: Record<string, string>;
};

function putToBucket(
    { url, headers }: SignedUpload,
    file: File,
    onProgress: (percentage: number) => void,
): Promise<void> {
    return new Promise((resolve, reject) => {
        const request = new XMLHttpRequest();

        request.open('PUT', url);
        Object.entries(headers).forEach(([name, value]) =>
            request.setRequestHeader(name, value),
        );

        request.upload.onprogress = (event) => {
            if (event.lengthComputable) {
                onProgress(Math.round((event.loaded / event.total) * 100));
            }
        };
        request.onload = () =>
            request.status >= 200 && request.status < 300
                ? resolve()
                : reject(new Error(`Envio falhou: ${request.status}`));
        request.onerror = () => reject(new Error('Envio falhou'));

        request.send(file);
    });
}

export function usePhotoUpload(carId: number) {
    const signature = useHttp<{ size: number }, SignedUpload>({ size: 0 });
    const [progress, setProgress] = useState<number | null>(null);
    const [error, setError] = useState<string | null>(null);

    const fail = (message: string) => {
        setError(message);
        setProgress(null);
    };

    const send = async (original: File) => {
        setError(null);
        setProgress(0);

        let photo: File;

        try {
            photo = await resizePhoto(original);
        } catch {
            fail('Não foi possível abrir esta imagem. Use JPG, PNG ou WebP.');

            return;
        }

        let signed: SignedUpload;

        try {
            signature.transform(() => ({ size: photo.size }));
            signed = await signature.submit(upload(carId));
            await putToBucket(signed, photo, setProgress);
        } catch {
            fail('Não foi possível enviar a foto. Tente de novo.');

            return;
        }

        router.post(
            store.url(carId),
            { path: signed.path },
            {
                preserveScroll: true,
                only: ['car'],
                onError: (errors) => setError(errors.path),
                onFinish: () => setProgress(null),
            },
        );
    };

    return { send, progress, error };
}
