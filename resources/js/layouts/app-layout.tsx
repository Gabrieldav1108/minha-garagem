import { Link, usePage } from '@inertiajs/react';
import { CarFront, ChevronDown, Search } from 'lucide-react';
import type { PropsWithChildren } from 'react';
import BrandMark from '@/components/brand-mark';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { UserMenuContent } from '@/components/user-menu-content';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { cn } from '@/lib/utils';
import { garage } from '@/routes';
import { search } from '@/routes/cars';

const navItems = [
    { title: 'Garagem', href: garage(), icon: CarFront },
    { title: 'Buscar carro', href: search(), icon: Search },
];

export default function AppLayout({ children }: PropsWithChildren) {
    const { user } = usePage().props.auth;
    const { isCurrentUrl } = useCurrentUrl();

    return (
        <div className="min-h-svh pb-24 sm:pb-0">
            <header className="mx-auto grid h-20 max-w-6xl grid-cols-[1fr_auto] items-center px-4 sm:grid-cols-[1fr_auto_1fr] sm:px-6">
                <Link href={garage()} className="w-fit py-3">
                    <BrandMark />
                </Link>

                {/* No celular a navegação fica fixa embaixo, ao alcance do polegar. */}
                <nav
                    aria-label="Principal"
                    className="fixed inset-x-4 bottom-4 z-40 flex gap-1 rounded-full border bg-card p-1.5 shadow-lg shadow-foreground/10 sm:static sm:border-0 sm:shadow-none"
                >
                    {navItems.map((item) => {
                        const isCurrent = isCurrentUrl(item.href);

                        return (
                            <Link
                                key={item.title}
                                href={item.href}
                                aria-current={isCurrent ? 'page' : undefined}
                                className={cn(
                                    'flex h-11 flex-1 items-center justify-center gap-2 rounded-full px-5 text-sm font-semibold whitespace-nowrap transition-colors sm:h-10',
                                    isCurrent
                                        ? 'bg-foreground text-white'
                                        : 'text-muted-foreground hover:bg-muted hover:text-foreground',
                                )}
                            >
                                <item.icon className="size-4" />
                                {item.title}
                            </Link>
                        );
                    })}
                </nav>

                <DropdownMenu>
                    <DropdownMenuTrigger asChild>
                        <Button
                            variant="ghost"
                            className="max-w-44 justify-self-end hover:bg-card"
                        >
                            <span className="truncate">{user.name}</span>
                            <ChevronDown />
                        </Button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent className="w-60" align="end">
                        <UserMenuContent user={user} />
                    </DropdownMenuContent>
                </DropdownMenu>
            </header>

            <main className="mx-auto max-w-6xl px-4 pt-4 pb-12 sm:px-6">
                {children}
            </main>
        </div>
    );
}
