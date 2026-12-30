/** Ilustração genérica de carro: a FIPE não fornece fotos dos carros. */
export default function CarSilhouette({ className }: { className?: string }) {
    return (
        <svg viewBox="0 0 400 146" aria-hidden="true" className={className}>
            <ellipse cx="202" cy="137" rx="182" ry="6" opacity=".12" />
            <path
                className="fill-primary"
                d="M22 106C17 94 20 82 31 77 50 70 72 66 94 62 120 40 148 26 190 24c50-2 92 2 122 20 14 8 26 14 40 19 17 6 26 18 26 34v7c0 6-4 8-10 8h-28a32 32 0 0 0-64 0H136a32 32 0 0 0-64 0H34c-7 0-10-2-12-6Z"
            />
            <path
                fill="#fff"
                opacity=".88"
                d="M116 62c20-16 42-25 72-26h10v27l-82 3Zm94-26c36-1 64 3 84 14l16 11-100 2Z"
            />
            <path
                fill="none"
                stroke="#fff"
                strokeWidth="2"
                strokeLinecap="round"
                opacity=".4"
                d="M204 66v38M218 76h14M122 76h14M144 104h124"
            />
            <path fill="#fff" d="m28 84 24-7-5 10-20 3Z" />
            <path
                className="fill-destructive"
                d="M362 72c8 4 13 10 15 17l-13-3Z"
            />
            {[104, 308].map((x) => (
                <g key={x}>
                    <circle
                        cx={x}
                        cy="112"
                        r="25"
                        className="fill-foreground"
                    />
                    <circle cx={x} cy="112" r="15" fill="#dfe5ec" />
                    <path
                        className="stroke-foreground"
                        strokeWidth="3"
                        d={`M${x} 98v28M${x - 12} 105l24 14M${x - 12} 119l24-14`}
                    />
                </g>
            ))}
        </svg>
    );
}
