import { Banknote } from 'lucide-react';

export default function AppLogo() {
    return (
        <>
            <div className="flex aspect-square size-8 items-center justify-center rounded-lg bg-blue-600 text-white">
                <Banknote className="size-5" />
            </div>
            <div className="ml-1 grid flex-1 text-left text-sm">
                <span className="mb-0.5 truncate leading-tight font-bold text-lg">
                    Creative<span className="text-blue-600 dark:text-blue-500">Pay</span>
                </span>
            </div>
        </>
    );
}

