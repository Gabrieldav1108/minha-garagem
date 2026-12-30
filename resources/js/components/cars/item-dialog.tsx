import { useForm } from '@inertiajs/react';
import type { ReactNode, SyntheticEvent } from 'react';
import { useState } from 'react';
import ConfirmDelete from '@/components/confirm-delete';
import Field from '@/components/field';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { centsToInput } from '@/lib/utils';
import { destroy, store, update } from '@/routes/cars/items';
import type { Item, Option } from '@/types';

type Props = {
    carId: number;
    item?: Item;
    categories: Option[];
    priorities: Option<number>[];
};

function ItemForm({
    carId,
    item,
    categories,
    priorities,
    onSaved,
}: Props & { onSaved: () => void }) {
    const form = useForm({
        name: item?.name ?? '',
        category: item?.category ?? 'other',
        priority: (item?.priority ?? 2).toString(),
        quantity: (item?.quantity ?? 1).toString(),
        estimated_price: centsToInput(item?.estimated_price_cents ?? null),
        url: item?.url ?? '',
        notes: item?.notes ?? '',
    });

    const submit = (event: SyntheticEvent) => {
        event.preventDefault();
        form.submit(
            item ? update({ car: carId, item: item.id }) : store(carId),
            {
                preserveScroll: true,
                only: ['car', 'items'],
                onSuccess: onSaved,
            },
        );
    };

    return (
        <form onSubmit={submit} className="grid grid-cols-2 gap-5">
            <Field
                id="name"
                label="Item"
                error={form.errors.name}
                className="col-span-2"
            >
                <Input
                    id="name"
                    value={form.data.name}
                    onChange={(e) => form.setData('name', e.target.value)}
                    required
                    maxLength={120}
                    autoComplete="off"
                />
            </Field>
            <Field id="category" label="Categoria" error={form.errors.category}>
                <Select
                    value={form.data.category}
                    onValueChange={(value) => form.setData('category', value)}
                >
                    <SelectTrigger id="category" className="w-full">
                        <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                        {categories.map((option) => (
                            <SelectItem key={option.value} value={option.value}>
                                {option.label}
                            </SelectItem>
                        ))}
                    </SelectContent>
                </Select>
            </Field>
            <Field
                id="priority"
                label="Prioridade"
                error={form.errors.priority}
            >
                <Select
                    value={form.data.priority}
                    onValueChange={(value) => form.setData('priority', value)}
                >
                    <SelectTrigger id="priority" className="w-full">
                        <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                        {priorities.map((option) => (
                            <SelectItem
                                key={option.value}
                                value={option.value.toString()}
                            >
                                {option.label}
                            </SelectItem>
                        ))}
                    </SelectContent>
                </Select>
            </Field>
            <Field
                id="quantity"
                label="Quantidade"
                error={form.errors.quantity}
            >
                <Input
                    id="quantity"
                    type="number"
                    min={1}
                    max={999}
                    required
                    value={form.data.quantity}
                    onChange={(e) => form.setData('quantity', e.target.value)}
                />
            </Field>
            <Field
                id="estimated_price"
                label="Preço por unidade"
                error={form.errors.estimated_price}
            >
                <Input
                    id="estimated_price"
                    inputMode="decimal"
                    placeholder="R$ (opcional)"
                    value={form.data.estimated_price}
                    onChange={(e) =>
                        form.setData('estimated_price', e.target.value)
                    }
                    autoComplete="off"
                />
            </Field>
            <Field
                id="url"
                label="Link da loja"
                error={form.errors.url}
                className="col-span-2"
            >
                <Input
                    id="url"
                    inputMode="url"
                    placeholder="https:// (opcional)"
                    value={form.data.url}
                    onChange={(e) => form.setData('url', e.target.value)}
                    autoComplete="off"
                />
            </Field>
            <Field
                id="notes"
                label="Observação"
                error={form.errors.notes}
                className="col-span-2"
            >
                <textarea
                    id="notes"
                    rows={3}
                    maxLength={1000}
                    value={form.data.notes}
                    onChange={(e) => form.setData('notes', e.target.value)}
                    className="rounded-lg border border-input bg-card px-4 py-3 text-base outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 md:text-sm"
                />
            </Field>
            <div className="col-span-2 flex flex-wrap items-center justify-between gap-2">
                <Button type="submit" size="lg" disabled={form.processing}>
                    {item ? 'Salvar item' : 'Adicionar à lista'}
                </Button>
                {item && (
                    <ConfirmDelete
                        url={destroy.url({ car: carId, item: item.id })}
                        action="Excluir item"
                        title={`Excluir ${item.name}?`}
                        description="O item sai da lista e não dá para desfazer."
                    />
                )}
            </div>
        </form>
    );
}

export default function ItemDialog({
    children,
    ...props
}: Props & { children: ReactNode }) {
    const [open, setOpen] = useState(false);

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <DialogTrigger asChild>{children}</DialogTrigger>
            <DialogContent>
                <DialogTitle>
                    {props.item ? 'Editar item' : 'Adicionar item'}
                </DialogTitle>
                <DialogDescription className="sr-only">
                    Dados do item da lista de compras.
                </DialogDescription>
                <ItemForm {...props} onSaved={() => setOpen(false)} />
            </DialogContent>
        </Dialog>
    );
}
