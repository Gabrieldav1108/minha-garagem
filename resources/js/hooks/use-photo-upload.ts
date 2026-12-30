import { router, useHttp } from '@inertiajs/react';
import { useState } from 'react';
import { resizePhoto } from '@/lib/resize-photo';
import { store, upload } from '@/routes/cars/photos';

type SignedUpload = {
    path: string;
    url: string;
    headers: Record<string, string>;
};

type Progress = { current: number; total: number; percentage: number };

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
    const [progress, setProgress] = useState<Progress | null>(null);
    const [error, setError] = useState<string | null>(null);

    const sendOne = async (
        photo: File,
        onProgress: (percentage: number) => void,
    ): Promise<string> => {
        signature.transform(() => ({ size: photo.size }));
        const signed = await signature.submit(upload(carId));
        await putToBucket(signed, photo, onProgress);

        return signed.path;
    };

    const send = async (files: File[], notice: string | null = null) => {
        const total = files.length;
        const paths: string[] = [];
        let message = notice;

        setError(null);

        for (const [index, file] of files.entries()) {
            const report = (percentage: number) =>
                setProgress({ current: index + 1, total, percentage });

            report(0);

            const photo = await resizePhoto(file).catch(() => null);

            if (!photo) {
                message = `Não foi possível abrir "${file.name}". Use JPG, PNG ou WebP.`;
                continue;
            }

            try {
                paths.push(await sendOne(photo, report));
            } catch {
                message = `Não foi possível enviar "${file.name}". Tente de novo.`;
            }
        }

        setError(message);

        if (paths.length === 0) {
            setProgress(null);

            return;
        }

        router.post(
            store.url(carId),
            { paths },
            {
                preserveScroll: true,
                only: ['photos'],
                onError: (errors) => setError(Object.values(errors)[0]),
                onFinish: () => setProgress(null),
            },
        );
    };

    return { send, progress, error };
}
