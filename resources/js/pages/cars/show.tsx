import { Deferred, Head } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import { useState } from 'react';
import CarDialog from '@/components/cars/car-dialog';
import CarCarousel from '@/components/cars/car-carousel';
import CarPhotoActions from '@/components/cars/car-photo-actions';
import ItemDialog from '@/components/cars/item-dialog';
import ItemRow from '@/components/cars/item-row';
import ConfirmDelete from '@/components/confirm-delete';
import ProgressBar from '@/components/progress-bar';
import { Button } from '@/components/ui/button';
import { summarize } from '@/lib/items';
import { formatCents, pluralize } from '@/lib/utils';
import { destroy } from '@/routes/cars';
import type { Car, CarPhoto, FipeVehicle, Item, Option } from '@/types';

type Fipe = { vehicle: FipeVehicle | null; error: string | null };

type Props = {
    car: Car;
    items: Item[];
    photos: CarPhoto[];
    maxPhotos: number;
    categories: Option[];
    priorities: Option<number>[];
    fipe?: Fipe;
};

function FipePrice({ fipe }: { fipe?: Fipe }) {
    if (!fipe?.vehicle) {
        return (
            <p className="text-sm text-muted-foreground">
                {fipe?.error ?? 'Consultando o preço FIPE…'}
            </p>
        );
    }

    return (
        <>
            <p className="text-2xl font-bold tracking-tight tabular-nums">
                {fipe.vehicle.price}
            </p>
            <p className="text-sm text-muted-foreground">
                FIPE {fipe.vehicle.codeFipe}, {fipe.vehicle.referenceMonth}
            </p>
        </>
    );
}

export default function CarShow({
    car,
    items,
    photos,
    maxPhotos,
    categories,
    priorities,
    fipe,
}: Props) {
    const [scrolledTo, setScrolledTo] = useState(0);
    const current = Math.max(0, Math.min(scrolledTo, photos.length - 1));
    const { pending, purchased, missingCents, spentCents, hasUnpriced } =
        summarize(items);
    const options = { carId: car.id, categories, priorities };
    const personalData = [
        ['Placa', car.plate],
        ['Cor', car.color],
        [
            'Quilometragem',
            car.mileage === null
                ? null
                : `${car.mileage.toLocaleString('pt-BR')} km`,
        ],
    ];

    return (
        <>
            <Head title={car.nickname ?? car.model} />

            <section className="grid overflow-hidden rounded-3xl bg-secondary md:grid-cols-2">
                <div className="self-center p-6 sm:p-10">
                    <p className="text-muted-foreground">
                        {car.brand}, {car.year}, {car.fuel}
                    </p>
                    <h1 className="mt-1 text-3xl leading-tight font-bold tracking-tight text-balance wrap-anywhere sm:text-4xl">
                        {car.nickname ?? car.model}
                    </h1>
                    {car.nickname && (
                        <p className="mt-1 text-muted-foreground">
                            {car.model}
                        </p>
                    )}
                    <div className="mt-6 min-h-13">
                        <Deferred data="fipe" fallback={<FipePrice />}>
                            <FipePrice fipe={fipe} />
                        </Deferred>
                    </div>
                    <CarPhotoActions
                        carId={car.id}
                        photoCount={photos.length}
                        maxPhotos={maxPhotos}
                        current={photos[current]}
                    />
                </div>
                <div className="relative aspect-[2/1] max-md:order-first md:aspect-auto md:min-h-80">
                    <div className="absolute inset-0">
                        <CarCarousel
                            photos={photos}
                            name={car.nickname ?? car.model}
                            current={current}
                            onChange={setScrolledTo}
                        />
                    </div>
                </div>
            </section>

            <div className="mt-5 grid items-start gap-5 md:grid-cols-[1fr_20rem]">
                <div className="min-w-0 space-y-5">
                    <section className="rounded-3xl bg-card p-6 sm:p-8">
                        <div className="flex flex-wrap items-end justify-between gap-4">
                            <div>
                                <h2 className="text-sm text-muted-foreground">
                                    Falta comprar
                                </h2>
                                <p className="text-3xl font-bold tracking-tight tabular-nums">
                                    {formatCents(missingCents)}
                                </p>
                            </div>
                            <ItemDialog {...options}>
                                <Button>
                                    <Plus />
                                    Adicionar item
                                </Button>
                            </ItemDialog>
                        </div>
                        {items.length > 0 && (
                            <div className="mt-5">
                                <ProgressBar
                                    value={purchased.length}
                                    max={items.length}
                                    label="Itens comprados"
                                />
                                <p className="mt-3 text-sm text-muted-foreground">
                                    {purchased.length} de{' '}
                                    {pluralize(
                                        items.length,
                                        'item comprado',
                                        'itens comprados',
                                    )}
                                    , {formatCents(spentCents)} gastos.
                                    {hasUnpriced &&
                                        ' Itens sem preço não entram no total.'}
                                </p>
                            </div>
                        )}
                        {pending.length > 0 ? (
                            <ul className="mt-4 divide-y border-t">
                                {pending.map((item) => (
                                    <ItemRow
                                        key={item.id}
                                        item={item}
                                        {...options}
                                    />
                                ))}
                            </ul>
                        ) : (
                            <p className="mt-6 text-muted-foreground">
                                {items.length === 0
                                    ? 'Sua lista está vazia. Comece pelo que mais faz falta no carro.'
                                    : 'Você já comprou tudo da lista.'}
                            </p>
                        )}
                    </section>

                    {purchased.length > 0 && (
                        <section className="rounded-3xl bg-card p-6 sm:p-8">
                            <h2 className="text-xl font-bold tracking-tight">
                                Comprados
                            </h2>
                            <ul className="mt-2 divide-y">
                                {purchased.map((item) => (
                                    <ItemRow
                                        key={item.id}
                                        item={item}
                                        {...options}
                                    />
                                ))}
                            </ul>
                        </section>
                    )}
                </div>

                <aside className="rounded-3xl bg-card p-6">
                    <h2 className="text-xl font-bold tracking-tight">
                        Dados do carro
                    </h2>
                    <dl className="my-4 divide-y">
                        {personalData.map(([label, value]) => (
                            <div
                                key={label}
                                className="flex justify-between gap-4 py-3"
                            >
                                <dt className="text-muted-foreground">
                                    {label}
                                </dt>
                                <dd className="text-right font-medium wrap-anywhere">
                                    {value ?? 'Não informado'}
                                </dd>
                            </div>
                        ))}
                    </dl>
                    <CarDialog car={car} />
                    <div className="mt-2 flex justify-center">
                        <ConfirmDelete
                            url={destroy.url(car.id)}
                            action="Remover carro"
                            title="Remover este carro da garagem?"
                            description="A lista de itens e as fotos também serão apagadas. Não dá para desfazer."
                        />
                    </div>
                </aside>
            </div>
        </>
    );
}
