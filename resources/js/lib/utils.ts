import type { InertiaLinkProps } from '@inertiajs/react';
import { clsx } from 'clsx';
import type { ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function toUrl(url: NonNullable<InertiaLinkProps['href']>): string {
    return typeof url === 'string' ? url : url.url;
}

const currency = new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
});

export function formatCents(cents: number): string {
    return currency.format(cents / 100);
}

/** Valor para preencher um campo de preço: 125090 vira "1250,90". */
export function centsToInput(cents: number | null): string {
    return cents === null ? '' : (cents / 100).toFixed(2).replace('.', ',');
}

export function pluralize(
    count: number,
    singular: string,
    plural: string,
): string {
    return `${count} ${count === 1 ? singular : plural}`;
}
