<script setup>
import { ref } from 'vue';
import { Head, router } from '@statamic/cms/inertia';
import { Button, CardPanel, Header, Table, TableCell, TableRow, TableRows } from '@statamic/cms/ui';

const props = defineProps({
    title: { type: String, required: true },
    invalidateUrl: { type: String, required: true },
    sections: { type: Array, required: true },
});

const processing = ref(null);

function invalidate(section, item) {
    const key = `${section.type}:${item.handle}`;

    router.post(
        props.invalidateUrl,
        { type: section.type, handle: item.handle },
        {
            preserveScroll: true,
            onStart: () => (processing.value = key),
            onFinish: () => (processing.value = null),
        },
    );
}
</script>

<template>
    <div class="max-w-5xl 3xl:max-w-6xl mx-auto" data-max-width-wrapper>
        <Head :title="title" />

        <Header :title="title" icon="link" />

        <div class="space-y-4">
            <CardPanel v-for="section in sections" :key="section.type" :heading="section.title">
                <Table>
                    <TableRows>
                        <TableRow v-for="item in section.items" :key="item.handle">
                            <TableCell style="width: 100%">{{ item.title }}</TableCell>
                            <TableCell style="text-align: end; white-space: nowrap">
                                <Button
                                    size="sm"
                                    :text="__('Invalidate')"
                                    :loading="processing === `${section.type}:${item.handle}`"
                                    :disabled="processing !== null"
                                    @click="invalidate(section, item)"
                                />
                            </TableCell>
                        </TableRow>
                    </TableRows>
                </Table>
            </CardPanel>
        </div>
    </div>
</template>
