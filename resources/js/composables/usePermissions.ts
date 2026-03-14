import { usePage } from '@inertiajs/vue3';

export function usePermissions() {
    const { auth } = usePage().props;

    const can = (permission: string) => {
        // @ts-ignore
        return auth.permissions.includes(permission);
    };

    const canAny = (permissions: Array<string>) => {
        // @ts-ignore
        return permissions.some((p) => auth.permissions.includes(p));
    };

    const canAll = (permissions: any) => {
        // @ts-ignore
        return permissions.every((p) => auth.permissions.includes(p));
    };

    return { can, canAny, canAll };
}
