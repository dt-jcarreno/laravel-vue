<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { FileText, Pencil, Plus, Trash2 } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { usePermissions } from '@/composables/usePermissions';

const { can } = usePermissions();

type Post = {
    id: number;
    title: string;
    body: string;
    created_at: string;
    user: { name: string };
};

defineProps<{ posts: Post[] }>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Posts', href: '/posts' },
];

function destroy(id: number) {
    if (confirm('¿Eliminar este post?')) {
        router.delete(`/posts/${id}`);
    }
}
</script>

<template>
    <Head title="Posts" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <FileText class="h-5 w-5" />
                    <h1 class="text-xl font-semibold">Posts</h1>
                </div>
                <Button as-child>
                    <Link href="/posts/create">
                        <Plus class="mr-2 h-4 w-4" />
                        Nuevo Post
                    </Link>
                </Button>
            </div>

            <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium">#</th>
                            <th class="px-4 py-3 text-left font-medium">Título</th>
                            <th class="px-4 py-3 text-left font-medium">Autor</th>
                            <th class="px-4 py-3 text-left font-medium">Fecha</th>
                            <th class="px-4 py-3 text-right font-medium">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-if="posts.length === 0"
                        >
                            <td colspan="5" class="px-4 py-8 text-center text-muted-foreground">
                                No hay posts todavía.
                            </td>
                        </tr>
                        <tr
                            v-for="post in posts"
                            :key="post.id"
                            class="border-t border-sidebar-border/70 dark:border-sidebar-border hover:bg-muted/30 transition-colors"
                        >
                            <td class="px-4 py-3 text-muted-foreground">{{ post.id }}</td>
                            <td class="px-4 py-3 font-medium">{{ post.title }}</td>
                            <td class="px-4 py-3 text-muted-foreground">{{ post.user.name }}</td>
                            <td class="px-4 py-3 text-muted-foreground">
                                {{ new Date(post.created_at).toLocaleDateString() }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <Button v-if="can('edit-all-posts') || ($page.props.auth.user.id === post.user.id)" variant="outline" size="sm" as-child>
                                        <Link :href="`/posts/${post.id}/edit`">
                                            <Pencil class="h-4 w-4" />
                                        </Link>
                                    </Button>
                                    <Button v-if="can('delete-all-posts') || ($page.props.auth.user.id === post.user.id)" variant="destructive" size="sm" @click="destroy(post.id)">
                                        <Trash2 class="h-4 w-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
