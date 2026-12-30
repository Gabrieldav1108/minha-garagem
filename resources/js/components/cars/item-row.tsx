import { router, useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useState } from 'react';
import ItemDialog from '@/components/cars/item-dialog';
import Field from '@/components/field';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { estimatedTotal } from '@/lib/items';
import { centsToInput, cn, formatCents } from '@/lib/utils';
import { destroy, store } from '@/routes/cars/items/purchase';
import type { Item, Option } from '@/types';

type Props = {
    carId: number;
    item: Item;
    categories: Option[];
    priorities: Option<number>[];
};

function PurchaseForm({ carId, item }: { carId: number; item: Item }) {
    const form = useForm({ paid_price: centsToInput(estimatedTotal(item)) });

    const submit = (event: SyntheticEvent) => {
        event.preventDefault();
        form.submit(store({ car: carId, item: item.id }), {
            preserveScroll: true,
            only: ['car', 'items'],
        });
    };

    return (
        <form onSubmit={submit} className="grid gap-5">
            <Field
                id="paid_price"
                label="Valor total pago (R$)"
                error={form.errors.paid_price}
            >
                <Input
                    id="paid_price"
                    inputMode="decimal"
                    required
                    value={form.data.paid_price}
                    onChange={(e) => form.setData('paid_price', e.target.value)}
                    autoComplete="off"
                />
            </Field>
            <Button type="submit" size="lg" disabled={form.processing}>
                Marcar como comprado
            </Button>
        </form>
    );
}

export default function ItemRow({
    carId,
    item,
    categories,
    priorities,
}: Props) {
    const [purchasing, setPurchasing] = useState(false);
    const estimate = estimatedTotal(item);
    const price = item.purchased ? item.paid_price_cents : estimate;
    const details = [
        categories.find(({ value }) => value === item.category)?.label,
        `prioridade ${priorities
            .find(({ value }) => value === item.priority)
            ?.label.toLowerCase()}`,
        item.quantity > 1 && `${item.quantity} unidades`,
    ].filter(Boolean);

    const toggle = () => {
        if (!item.purchased) {
            setPurchasing(true);

            return;
        }

        router.delete(destroy.url({ car: carId, item: item.id }), {
            preserveScroll: true,
            only: ['car', 'items'],
        });
    };

    return (
        <li className="flex items-start gap-4 py-4">
            <Checkbox
                id={`item-${item.id}`}
                checked={item.purchased}
                onCheckedChange={toggle}
                aria-label={`Comprado: ${item.name}`}
                className="mt-0.5 size-6"
            />
            <div className="min-w-0 grow">
                <div className="flex flex-wrap items-baseline justify-between gap-x-4">
                    <label
                        htmlFor={`item-${item.id}`}
                        className={cn(
                            'min-w-0 cursor-pointer font-semibold wrap-anywhere',
                            item.purchased &&
                                'font-normal text-muted-foreground line-through',
                        )}
                    >
                        {item.name}
                    </label>
                    <span className="tabular-nums">
                        {price === null ? 'Sem preço' : formatCents(price)}
                    </span>
                </div>
                <p className="text-sm text-muted-foreground">
                    {details.join(', ')}
                    {item.purchased &&
                        estimate !== null &&
                        ` (estimado em ${formatCents(estimate)})`}
                </p>
                {item.notes && (
                    <p className="mt-2 text-sm wrap-anywhere whitespace-pre-line">
                        {item.notes}
                    </p>
                )}
                <div className="mt-1 -ml-4 flex flex-wrap">
                    <ItemDialog
                        carId={carId}
                        item={item}
                        categories={categories}
                        priorities={priorities}
                    >
                        <Button
                            variant="ghost"
                            className="px-4 text-primary"
                            aria-label={`Editar ${item.name}`}
                        >
                            Editar
                        </Button>
                    </ItemDialog>
                    {item.url && (
                        <Button
                            variant="ghost"
                            className="px-4 text-primary"
                            asChild
                        >
                            <a
                                href={item.url}
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Ver na loja
                            </a>
                        </Button>
                    )}
                </div>
            </div>

            <Dialog open={purchasing} onOpenChange={setPurchasing}>
                <DialogContent>
                    <DialogTitle>Quanto você pagou?</DialogTitle>
                    <DialogDescription>{item.name}</DialogDescription>
                    <PurchaseForm carId={carId} item={item} />
                </DialogContent>
            </Dialog>
        </li>
    );
}
