import { Head, router, useForm } from '@inertiajs/react';
import { useState } from 'react';
import CarSilhouette from '@/components/car-silhouette';
import Field from '@/components/field';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { cn, pluralize } from '@/lib/utils';
import { search, store } from '@/routes/cars';
import type { FipeOption, FipeVehicle } from '@/types';

type Selection = { brand: string; model: string; year: string };

type Props = {
    selection: Selection;
    brands: FipeOption[];
    models: FipeOption[];
    years: FipeOption[];
    vehicle: FipeVehicle | null;
    fipeError: string | null;
};

const normalize = (text: string) =>
    text
        .normalize('NFD')
        .replace(/\p{Diacritic}/gu, '')
        .toLowerCase();

export default function CarSearch({
    selection,
    brands,
    models,
    years,
    vehicle,
    fipeError,
}: Props) {
    const [query, setQuery] = useState('');
    const [loading, setLoading] = useState(false);
    const saveForm = useForm(selection);

    const terms = normalize(query).split(/\s+/);
    const matches = models.filter(({ name }) => {
        const text = normalize(name);

        return terms.every((term) => text.includes(term));
    });

    const select = (next: Partial<Selection>) =>
        router.get(
            search.url(),
            Object.fromEntries(
                Object.entries(next).filter(([, value]) => value),
            ),
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => setLoading(true),
                onFinish: () => setLoading(false),
            },
        );

    const save = () => {
        saveForm.transform(() => selection);
        saveForm.submit(store());
    };

    return (
        <>
            <Head title="Buscar carro" />
            <h1 className="text-4xl font-bold tracking-tight">Buscar carro</h1>

            {fipeError && (
                <div
                    role="alert"
                    className="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-3xl bg-card p-6"
                >
                    <p className="font-medium text-destructive">{fipeError}</p>
                    <Button
                        variant="secondary"
                        disabled={loading}
                        onClick={() => select(selection)}
                    >
                        Tentar de novo
                    </Button>
                </div>
            )}

            <div className="mt-8 grid items-start gap-5 md:grid-cols-[1fr_22rem]">
                <div
                    aria-busy={loading}
                    className="min-w-0 space-y-6 rounded-3xl bg-card p-6 sm:p-8"
                >
                    <Field id="brand" label="Marca">
                        <Select
                            value={selection.brand}
                            onValueChange={(brand) => {
                                setQuery('');
                                select({ brand });
                            }}
                        >
                            <SelectTrigger id="brand" className="w-full">
                                <SelectValue placeholder="Escolha a marca" />
                            </SelectTrigger>
                            <SelectContent>
                                {brands.map(({ code, name }) => (
                                    <SelectItem key={code} value={code}>
                                        {name}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    </Field>

                    {models.length > 0 && (
                        <Field id="model" label="Modelo">
                            <Input
                                id="model"
                                type="search"
                                value={query}
                                onChange={(e) => setQuery(e.target.value)}
                                placeholder="Ex.: hb20 1.0"
                                autoComplete="off"
                            />
                            <p
                                role="status"
                                className="text-sm text-muted-foreground"
                            >
                                {matches.length === 0
                                    ? 'Nenhum modelo encontrado. Tente só o nome do carro, sem o motor.'
                                    : pluralize(
                                          matches.length,
                                          'modelo',
                                          'modelos',
                                      )}
                            </p>
                            <ul className="max-h-72 space-y-1 overflow-y-auto">
                                {matches.map(({ code, name }) => (
                                    <li key={code}>
                                        <button
                                            type="button"
                                            aria-pressed={
                                                code === selection.model
                                            }
                                            onClick={() =>
                                                select({
                                                    brand: selection.brand,
                                                    model: code,
                                                })
                                            }
                                            className={cn(
                                                'min-h-11 w-full cursor-pointer rounded-lg px-4 py-2.5 text-left -outline-offset-2 transition-colors hover:bg-muted',
                                                code === selection.model &&
                                                    'bg-secondary font-medium text-secondary-foreground',
                                            )}
                                        >
                                            {name}
                                        </button>
                                    </li>
                                ))}
                            </ul>
                        </Field>
                    )}

                    {years.length > 0 && (
                        <Field id="year" label="Ano e combustível">
                            <Select
                                key={selection.model}
                                value={selection.year}
                                onValueChange={(year) =>
                                    select({ ...selection, year })
                                }
                            >
                                <SelectTrigger id="year" className="w-full">
                                    <SelectValue placeholder="Escolha o ano" />
                                </SelectTrigger>
                                <SelectContent>
                                    {years.map(({ code, name }) => (
                                        <SelectItem key={code} value={code}>
                                            {name}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                        </Field>
                    )}
                </div>

                <div className="overflow-hidden rounded-3xl bg-card md:sticky md:top-5">
                    <div className="bg-secondary px-8 py-6">
                        <CarSilhouette className="w-full" />
                    </div>
                    <div className="p-6" aria-live="polite">
                        {vehicle ? (
                            <>
                                <p className="text-sm text-muted-foreground">
                                    {vehicle.brand},{' '}
                                    {
                                        years.find(
                                            ({ code }) =>
                                                code === selection.year,
                                        )?.name
                                    }
                                </p>
                                <h2 className="mt-1 text-xl leading-snug font-bold tracking-tight text-balance">
                                    {vehicle.model}
                                </h2>
                                <p className="mt-6 text-3xl font-bold tracking-tight tabular-nums">
                                    {vehicle.price}
                                </p>
                                <p className="text-sm text-muted-foreground">
                                    Preço FIPE em {vehicle.referenceMonth}
                                </p>
                                <Button
                                    size="lg"
                                    className="mt-6 w-full"
                                    disabled={saveForm.processing || loading}
                                    onClick={save}
                                >
                                    Salvar na garagem
                                </Button>
                                <InputError
                                    message={saveForm.errors.year}
                                    className="mt-3"
                                />
                            </>
                        ) : (
                            <p className="text-muted-foreground">
                                {loading
                                    ? 'Consultando a tabela FIPE…'
                                    : 'Escolha marca, modelo e ano para ver o preço FIPE.'}
                            </p>
                        )}
                    </div>
                </div>
            </div>
        </>
    );
}
