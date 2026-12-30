import { Link } from '@inertiajs/react';
import type { PropsWithChildren } from 'react';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { cn } from '@/lib/utils';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';

const navItems = [
    { title: 'Perfil', href: editProfile() },
    { title: 'Senha', href: editSecurity() },
];

export default function SettingsLayout({ children }: PropsWithChildren) {
    const { isCurrentUrl } = useCurrentUrl();

    return (
        <>
            <p className="text-4xl font-bold tracking-tight">Minha conta</p>
            <div className="mt-6 grid gap-8 md:grid-cols-[12rem_1fr]">
                <nav
                    aria-label="Minha conta"
                    className="flex gap-1 md:flex-col"
                >
                    {navItems.map((item) => {
                        const isCurrent = isCurrentUrl(item.href);

                        return (
                            <Link
                                key={item.title}
                                href={item.href}
                                aria-current={isCurrent ? 'page' : undefined}
                                className={cn(
                                    'flex min-h-11 items-center rounded-full px-4 text-sm font-semibold',
                                    isCurrent
                                        ? 'bg-secondary text-secondary-foreground'
                                        : 'text-muted-foreground hover:text-foreground',
                                )}
                            >
                                {item.title}
                            </Link>
                        );
                    })}
                </nav>
                <section className="max-w-2xl space-y-12 rounded-3xl bg-card p-6 sm:p-8">
                    {children}
                </section>
            </div>
        </>
    );
}
