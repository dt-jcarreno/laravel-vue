<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { X } from 'lucide-vue-next';
import { reactive, ref } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { usePermissions } from '@/composables/usePermissions';

type User = {
    id: number;
    name: string;
    email: string;
    permissions: string[];
};

const { can } = usePermissions();

const props = defineProps<{
    users: User[];
    permissions: string[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Permisos', href: '/permissions' },
];

// Estado local de permisos por usuario
const userPermissions = reactive<Record<number, string[]>>(
    Object.fromEntries(props.users.map((u) => [u.id, [...u.permissions]])),
);

// Estado del select abierto por usuario
const selectedPermission = reactive<Record<number, string>>(
    Object.fromEntries(props.users.map((u) => [u.id, ''])),
);

const processing = ref<Record<number, boolean>>(
    Object.fromEntries(props.users.map((u) => [u.id, false])),
);

function availablePermissions(userId: number) {
    return props.permissions.filter(
        (p) => !userPermissions[userId].includes(p),
    );
}

function addPermission(userId: number) {
    const perm = selectedPermission[userId];

    if (perm && !userPermissions[userId].includes(perm)) {
        userPermissions[userId].push(perm);
        selectedPermission[userId] = '';
    }
}

function removePermission(userId: number, permission: string) {
    userPermissions[userId] = userPermissions[userId].filter(
        (p) => p !== permission,
    );
}

function save(userId: number) {
    processing.value[userId] = true;

    router.put(
        `/permissions/${userId}`,
        { permissions: userPermissions[userId] },
        {
            preserveScroll: true,
            onFinish: () => {
                processing.value[userId] = false;
            },
        },
    );
}
</script>

<template>
    <Head title="Permisos" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-4">
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-semibold">Gestión de Permisos</h1>
            </div>

            <div
                class="overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-muted-foreground">
                        <tr>
                            <th class="w-48 px-4 py-3 text-left font-medium">
                                Usuario
                            </th>
                            <th class="px-4 py-3 text-left font-medium">
                                Permisos asignados
                            </th>
                            <th
                                class="w-56 px-4 py-3 text-left font-medium"
                                v-if="can('edit-all-permissions')"
                            >
                                Agregar permiso
                            </th>
                            <th
                                class="w-28 px-4 py-3 text-right font-medium"
                                v-if="can('edit-all-permissions')"
                            >
                                Acción
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="user in users"
                            :key="user.id"
                            class="border-t border-sidebar-border/70 transition-colors hover:bg-muted/30 dark:border-sidebar-border"
                        >
                            <!-- Usuario -->
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ user.name }}</div>
                                <div class="text-xs text-muted-foreground">
                                    {{ user.email }}
                                </div>
                            </td>

                            <!-- Chips de permisos -->
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-if="
                                            userPermissions[user.id].length ===
                                            0
                                        "
                                        class="text-xs text-muted-foreground"
                                    >
                                        Sin permisos
                                    </span>
                                    <Badge
                                        v-for="perm in userPermissions[user.id]"
                                        :key="perm"
                                        variant="secondary"
                                        class="flex items-center gap-1 pr-1"
                                    >
                                        {{ perm }}
                                        <button
                                            v-if="can('edit-all-permissions')"
                                            type="button"
                                            class="ml-1 rounded-full p-0.5 transition-colors hover:bg-muted-foreground/20"
                                            @click="
                                                removePermission(user.id, perm)
                                            "
                                        >
                                            <X class="h-3 w-3" />
                                        </button>
                                    </Badge>
                                </div>
                            </td>

                            <!-- Select para agregar -->
                            <td
                                class="px-4 py-3"
                                v-if="can('edit-all-permissions')"
                            >
                                <div class="flex items-center gap-2">
                                    <Select
                                        v-model="selectedPermission[user.id]"
                                        @update:model-value="
                                            addPermission(user.id)
                                        "
                                    >
                                        <SelectTrigger class="w-44">
                                            <SelectValue
                                                placeholder="Agregar..."
                                            />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem
                                                v-if="
                                                    availablePermissions(
                                                        user.id,
                                                    ).length === 0
                                                "
                                                value="__none__"
                                                disabled
                                            >
                                                Sin más permisos
                                            </SelectItem>
                                            <SelectItem
                                                v-for="perm in availablePermissions(
                                                    user.id,
                                                )"
                                                :key="perm"
                                                :value="perm"
                                            >
                                                {{ perm }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>
                            </td>

                            <!-- Guardar -->
                            <td
                                class="px-4 py-3 text-right"
                                v-if="can('edit-all-permissions')"
                            >
                                <Button
                                    size="sm"
                                    :disabled="processing[user.id]"
                                    @click="save(user.id)"
                                >
                                    Guardar
                                </Button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
