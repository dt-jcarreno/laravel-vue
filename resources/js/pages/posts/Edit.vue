<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

type Post = {
    id: number;
    title: string;
    body: string;
};

const props = defineProps<{ post: Post }>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Posts', href: '/posts' },
    { title: 'Editar Post', href: `/posts/${props.post.id}/edit` },
];

const form = useForm({
    title: props.post.title,
    body: props.post.body,
});

function submit() {
    form.put(`/posts/${props.post.id}`);
}
</script>

<template>
    <Head title="Editar Post" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-4 max-w-2xl">
            <h1 class="text-xl font-semibold">Editar Post</h1>

            <form class="flex flex-col gap-6" @submit.prevent="submit">
                <div class="grid gap-2">
                    <Label for="title">Título</Label>
                    <Input
                        id="title"
                        v-model="form.title"
                        type="text"
                        placeholder="Título del post"
                        required
                    />
                    <InputError :message="form.errors.title" />
                </div>

                <div class="grid gap-2">
                    <Label for="body">Contenido</Label>
                    <textarea
                        id="body"
                        v-model="form.body"
                        rows="6"
                        placeholder="Escribe el contenido aquí..."
                        required
                        class="border-input bg-background placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 flex w-full rounded-md border px-3 py-2 text-sm shadow-xs outline-none focus-visible:ring-[3px] disabled:cursor-not-allowed disabled:opacity-50"
                    />
                    <InputError :message="form.errors.body" />
                </div>

                <div class="flex items-center gap-4">
                    <Button type="submit" :disabled="form.processing">
                        Actualizar
                    </Button>
                    <Button variant="outline" as-child>
                        <Link href="/posts">Cancelar</Link>
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
