type Props = { value: number; max: number; label: string };

export default function ProgressBar({ value, max, label }: Props) {
    const percent = max === 0 ? 0 : Math.round((value / max) * 100);

    return (
        <div
            role="progressbar"
            aria-label={label}
            aria-valuenow={percent}
            aria-valuemin={0}
            aria-valuemax={100}
            className="h-2 overflow-hidden rounded-full bg-border"
        >
            <div
                className="h-full rounded-full bg-primary transition-[width] duration-300 motion-reduce:transition-none"
                style={{ width: `${percent}%` }}
            />
        </div>
    );
}
