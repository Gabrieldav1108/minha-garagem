import CarSilhouette from '@/components/car-silhouette';
import type { CarPhoto } from '@/types';

type Props = { photo?: CarPhoto; alt: string };

export default function CarImage({ photo, alt }: Props) {
    if (photo) {
        return (
            <img
                src={photo.url}
                alt={alt}
                loading="lazy"
                className="size-full object-cover"
            />
        );
    }

    return (
        <div className="flex size-full items-center justify-center p-8">
            <CarSilhouette className="w-full" />
        </div>
    );
}
