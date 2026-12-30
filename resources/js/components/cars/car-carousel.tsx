import { ChevronLeft, ChevronRight } from 'lucide-react';
import { useEffect, useRef } from 'react';
import CarImage from '@/components/cars/car-image';
import { cn } from '@/lib/utils';
import type { CarPhoto } from '@/types';

type Props = {
    photos: CarPhoto[];
    name: string;
    current: number;
    onChange: (index: number) => void;
};

const arrow =
    'absolute top-1/2 flex size-11 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-black/50 text-white transition-colors outline-none hover:bg-black/70 focus-visible:ring-[3px] focus-visible:ring-white';

export default function CarCarousel({
    photos,
    name,
    current,
    onChange,
}: Props) {
    const track = useRef<HTMLDivElement>(null);
    const previousCount = useRef(photos.length);
    const count = photos.length;

    const goTo = (index: number) => {
        const element = track.current;

        element?.scrollTo({
            left: ((index + count) % count) * element.clientWidth,
        });
    };

    useEffect(() => {
        const element = track.current;

        if (element && count > previousCount.current) {
            element.scrollTo({
                left: previousCount.current * element.clientWidth,
            });
        }

        previousCount.current = count;
    }, [count]);

    if (count === 0) {
        return <CarImage alt={`Desenho do ${name}`} />;
    }

    return (
        <div
            role="group"
            aria-roledescription="carrossel"
            aria-label={`Fotos do ${name}`}
            className="relative size-full"
        >
            <div
                ref={track}
                onScroll={({ currentTarget: { scrollLeft, clientWidth } }) =>
                    onChange(Math.round(scrollLeft / clientWidth))
                }
                className="flex size-full snap-x snap-mandatory [scrollbar-width:none] overflow-x-auto motion-safe:scroll-smooth"
            >
                {photos.map((photo, index) => (
                    <div
                        key={photo.id}
                        className="size-full shrink-0 snap-center"
                    >
                        <CarImage
                            photo={photo}
                            alt={`Foto ${index + 1} de ${count} do ${name}`}
                        />
                    </div>
                ))}
            </div>
            {count > 1 && (
                <>
                    <button
                        type="button"
                        aria-label="Foto anterior"
                        onClick={() => goTo(current - 1)}
                        className={cn(arrow, 'left-3')}
                    >
                        <ChevronLeft />
                    </button>
                    <button
                        type="button"
                        aria-label="Próxima foto"
                        onClick={() => goTo(current + 1)}
                        className={cn(arrow, 'right-3')}
                    >
                        <ChevronRight />
                    </button>
                    <div className="absolute inset-x-0 bottom-3 flex justify-center">
                        <div className="flex rounded-full bg-black/50 px-1.5">
                            {photos.map((photo, index) => (
                                <button
                                    key={photo.id}
                                    type="button"
                                    aria-label={`Ver foto ${index + 1} de ${count}`}
                                    aria-current={index === current}
                                    onClick={() => goTo(index)}
                                    className="cursor-pointer rounded-full p-1.5 outline-none focus-visible:ring-2 focus-visible:ring-white"
                                >
                                    <span
                                        className={cn(
                                            'block size-2 rounded-full bg-white transition-opacity',
                                            index !== current && 'opacity-40',
                                        )}
                                    />
                                </button>
                            ))}
                        </div>
                    </div>
                </>
            )}
        </div>
    );
}
