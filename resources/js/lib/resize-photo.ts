const MAX_SIDE = 1600;

/**
 * Reduz a foto antes do envio, para gastar menos dados e espaço no bucket.
 * Redesenhar a imagem também descarta os metadados, como a localização.
 */
export async function resizePhoto(file: File): Promise<File> {
    const bitmap = await createImageBitmap(file);
    const scale = Math.min(1, MAX_SIDE / Math.max(bitmap.width, bitmap.height));
    const canvas = document.createElement('canvas');
    canvas.width = Math.round(bitmap.width * scale);
    canvas.height = Math.round(bitmap.height * scale);

    const context = canvas.getContext('2d');

    if (!context) {
        throw new Error('Canvas indisponível');
    }

    // O JPEG não tem transparência: sem isto, áreas vazias de um PNG ficam pretas.
    context.fillStyle = '#fff';
    context.fillRect(0, 0, canvas.width, canvas.height);
    context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
    bitmap.close();

    const blob = await new Promise<Blob | null>((resolve) => {
        canvas.toBlob(resolve, 'image/jpeg', 0.85);
    });

    if (!blob) {
        throw new Error('Não foi possível converter a foto');
    }

    return new File([blob], 'foto.jpg', { type: 'image/jpeg' });
}
