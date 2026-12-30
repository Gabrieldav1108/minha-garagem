import CarSilhouette from '@/components/car-silhouette';
import { cn } from '@/lib/utils';
import type { Car } from '@/types';

type Props = { car: Car; className?: string };

export default function CarImage({ car, className }: Props) {
    if (car.photo_url) {
        return (
            <img
                src={car.photo_url}
                alt={`Foto do ${car.nickname ?? car.model}`}
                className={cn('size-full object-cover', className)}
            />
        );
    }

    return (
        <div
            className={cn(
                'flex size-full items-center justify-center p-8',
                className,
            )}
        >
            <CarSilhouette className="w-full" />
        </div>
    );
}
