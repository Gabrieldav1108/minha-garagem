export type Car = {
    id: number;
    brand: string;
    model: string;
    year: string;
    fuel: string;
    nickname: string | null;
    plate: string | null;
    color: string | null;
    mileage: number | null;
};

export type CarPhoto = { id: number; url: string };

export type Item = {
    id: number;
    name: string;
    category: string;
    priority: number;
    quantity: number;
    /** Por unidade. */
    estimated_price_cents: number | null;
    /** Total da compra. */
    paid_price_cents: number | null;
    url: string | null;
    notes: string | null;
    purchased: boolean;
};

export type Option<Value extends string | number = string> = {
    value: Value;
    label: string;
};

export type FipeOption = { code: string; name: string };

export type FipeVehicle = {
    price: string;
    brand: string;
    model: string;
    modelYear: number;
    fuel: string;
    codeFipe: string;
    referenceMonth: string;
};
