import type { ReactNode } from 'react';
import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';
import { cn } from '@/lib/utils';

type Props = {
    id: string;
    label: string;
    error?: string;
    className?: string;
    children: ReactNode;
};

export default function Field({
    id,
    label,
    error,
    className,
    children,
}: Props) {
    return (
        <div className={cn('grid content-start gap-2', className)}>
            <Label htmlFor={id}>{label}</Label>
            {children}
            <InputError message={error} role="alert" />
        </div>
    );
}
