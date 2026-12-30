import BrandMark from '@/components/brand-mark';
import CarSilhouette from '@/components/car-silhouette';
import type { AuthLayoutProps } from '@/types';

export default function AuthLayout({
    title = '',
    description = '',
    children,
}: AuthLayoutProps) {
    return (
        <div className="grid min-h-svh bg-card p-3 lg:grid-cols-2">
            <main className="flex flex-col p-4 sm:p-8">
                <BrandMark />
                <div className="mx-auto my-auto w-full max-w-sm py-10">
                    <h1 className="text-4xl leading-tight font-bold tracking-tight text-balance">
                        {title}
                    </h1>
                    <p className="mt-3 mb-8 text-muted-foreground">
                        {description}
                    </p>
                    {children}
                </div>
            </main>

            <div className="hidden flex-col justify-between overflow-hidden rounded-3xl bg-secondary p-12 lg:flex">
                <p className="max-w-md text-4xl leading-tight font-bold tracking-tight text-balance">
                    Seu carro, do jeito que você quer deixar.
                </p>
                <CarSilhouette className="my-auto w-full" />
                <p className="max-w-sm text-muted-foreground">
                    Salve seu carro, liste o que falta comprar e acompanhe
                    quanto já foi gasto.
                </p>
            </div>
        </div>
    );
}
