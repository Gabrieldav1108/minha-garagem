import { Head, Link } from '@inertiajs/react';
import { ArrowRight, Plus } from 'lucide-react';
import CarImage from '@/components/cars/car-image';
import CarSilhouette from '@/components/car-silhouette';
import ProgressBar from '@/components/progress-bar';
import { Button } from '@/components/ui/button';
import { summarize } from '@/lib/items';
import { cn, formatCents, pluralize } from '@/lib/utils';
import { search, show } from '@/routes/cars';
import type { Car, CarPhoto, Item } from '@/types';

type GarageCar = Car & { items: Item[]; photos: CarPhoto[] };

function CarCard({ car }: { car: GarageCar }) {
    const { purchased, missingCents } = summarize(car.items);

    return (
        <Link
            href={show(car.id)}
            className="group flex h-full flex-col overflow-hidden rounded-3xl bg-card transition-shadow hover:shadow-xl hover:shadow-foreground/5"
        >
            <div className="aspect-[2/1] shrink-0 overflow-hidden bg-secondary">
                <CarImage
                    photo={car.photos[0]}
                    alt={`Foto do ${car.nickname ?? car.model}`}
                />
            </div>
            <div className="flex grow flex-col p-6">
                <p className="text-sm text-muted-foreground">
                    {car.brand}, {car.year}
                    {car.nickname && `, ${car.model}`}
                </p>
                <h2 className="mt-1 text-2xl leading-tight font-bold tracking-tight text-balance wrap-anywhere">
                    {car.nickname ?? car.model}
                </h2>
                <div className="mt-auto pt-6">
                    {car.items.length > 0 && (
                        <>
                            <p className="text-sm text-muted-foreground">
                                Falta comprar
                            </p>
                            <p className="mb-4 text-3xl font-bold tracking-tight tabular-nums">
                                {formatCents(missingCents)}
                            </p>
                            <ProgressBar
                                value={purchased.length}
                                max={car.items.length}
                                label="Itens comprados"
                            />
                        </>
                    )}
                    <p className="mt-3 flex items-center justify-between text-sm text-muted-foreground">
                        {car.items.length === 0
                            ? 'Lista vazia'
                            : `${purchased.length} de ${pluralize(car.items.length, 'item comprado', 'itens comprados')}`}
                        <ArrowRight className="size-5 text-foreground transition-transform group-hover:translate-x-1 motion-reduce:transition-none" />
                    </p>
                </div>
            </div>
        </Link>
    );
}

export default function Garage({ cars }: { cars: GarageCar[] }) {
    if (cars.length === 0) {
        return (
            <>
                <Head title="Garagem" />
                <section className="grid items-center gap-8 rounded-3xl bg-secondary p-8 sm:p-12 md:grid-cols-2">
                    <div>
                        <h1 className="text-4xl font-bold tracking-tight text-balance">
                            Qual é o seu carro?
                        </h1>
                        <p className="mt-3 text-muted-foreground">
                            Encontre o modelo na tabela FIPE, salve na garagem e
                            monte a lista do que quer comprar para ele.
                        </p>
                        <Button asChild size="lg" className="mt-8">
                            <Link href={search()}>Buscar carro</Link>
                        </Button>
                    </div>
                    <CarSilhouette className="w-full max-md:order-first" />
                </section>
            </>
        );
    }

    return (
        <>
            <Head title="Garagem" />
            <h1 className="text-4xl font-bold tracking-tight">Sua garagem</h1>
            <ul className="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                {cars.map((car) => (
                    <li key={car.id}>
                        <CarCard car={car} />
                    </li>
                ))}
                <li>
                    <Link
                        href={search()}
                        className={cn(
                            'flex h-full min-h-44 flex-col items-center justify-center gap-3 rounded-3xl p-6 font-semibold transition-colors',
                            'border-2 border-dashed border-input/50 hover:border-primary hover:text-primary',
                        )}
                    >
                        <Plus className="size-7" />
                        Adicionar carro
                    </Link>
                </li>
            </ul>
        </>
    );
}
