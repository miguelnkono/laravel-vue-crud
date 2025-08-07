<script setup lang="ts">
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { Table, TableBody, TableCaption, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { Rocket, Pen, Trash } from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'products',
        href: '/products',
    },
];

const page = usePage();

interface Products {
    id: number;
    name: string;
    price: number;
    description: string;
}
interface Props {
    products: Products[];
}
const props = defineProps<Props>();

const handleProductDeletion = (productId: number) => {
    if (confirm('Are you sure you want to delete this product??')) {
        router.delete(route('products.destroy', {id: productId}));
    }
}
</script>

<template>
    <Head title="Product" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <div v-if="page.props.flash.message" class="mb-4">
                <Alert class="bg-blue-200">
                    <Rocket class="size-4" />
                    <AlertTitle>Notification</AlertTitle>
                    <AlertDescription>
                        {{ page.props.flash.message }}
                    </AlertDescription>
                </Alert>
            </div>

            <div>
                <Link :href="route('products.create')">
                    <Button>Create a product</Button>
                </Link>
            </div>

            <div class="mt-10">
                <Table>
                    <TableCaption>A list of your products.</TableCaption>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="w-[100px]"> ID </TableHead>
                            <TableHead>Name</TableHead>
                            <TableHead>Price</TableHead>
                            <TableHead>Description</TableHead>
                            <TableHead class="text-center"> Action </TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="product in products" :key="product.id">
                            <TableCell>{{ product.id }}</TableCell>
                            <TableCell class="font-medium">{{ product.name }}</TableCell>
                            <TableCell>{{ product.price }}</TableCell>
                            <TableCell>{{ product.description }}</TableCell>
                            <TableCell class="text-center space-x-1">
                                <Link :href="route('products.edit', {id: product.id})">
                                    <Button class="bg-slate-500">
                                        <Pen />
                                    </Button>
                                </Link>
                                <Button class="bg-red-600" @click="handleProductDeletion(product.id)">
                                    <Trash />
                                </Button>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>
    </AppLayout>
</template>
