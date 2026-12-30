import type { Item } from '@/types';

export function estimatedTotal(item: Item): number | null {
    return item.estimated_price_cents === null
        ? null
        : item.estimated_price_cents * item.quantity;
}

export function summarize(items: Item[]) {
    const pending = items.filter((item) => !item.purchased);
    const purchased = items.filter((item) => item.purchased);

    return {
        pending,
        purchased,
        missingCents: pending.reduce(
            (sum, item) => sum + (estimatedTotal(item) ?? 0),
            0,
        ),
        spentCents: purchased.reduce(
            (sum, item) => sum + (item.paid_price_cents ?? 0),
            0,
        ),
        hasUnpriced: pending.some(
            (item) => item.estimated_price_cents === null,
        ),
    };
}
