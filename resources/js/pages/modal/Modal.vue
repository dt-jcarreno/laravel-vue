<script setup lang="ts">

import { useModal } from '@inertiaui/modal-vue';

// @ts-ignore
const { props } = useModal();

console.log(props);

</script>

<template>
    <Modal>
        {{ $page }}
    </Modal>
</template>

<style scoped></style>
