<template>
    <MusicLayout>
        <template #title>
            Mes clés API
        </template>

        <template #content>
            <form @submit.prevent="submit" class="mb-8">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                        Nom
                    </label>
                    <input
                        id="name"
                        v-model="form.name"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        :class="{ 'border-red-500': form.errors.name }"
                        type="text"
                        placeholder="Nom de la clé"
                        required
                    >
                    <div class="text-red-500 text-sm">{{ form.errors.name }}</div>
                </div>

                <input
                    type="submit"
                    value="Créer une clé"
                    class="text-white font-bold py-2 px-4 rounded"
                    :class="[form.processing ? 'bg-gray-500' : 'bg-blue-500 hover:bg-blue-700']"
                    :disabled="form.processing"
                >
            </form>

            <div
                v-for="apiKey in apiKeys"
                :key="apiKey.uuid"
                class="mb-2"
            >
                {{ apiKey.name }} — {{ apiKey.key }}
                -
                <Link
                    :href="route('api-keys.destroy', { api_key: apiKey })"
                    as="button"
                    method="delete"
                    preserve-scroll
                >
                    Supprimer
                </Link>
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Index',
        components: {
            MusicLayout,
        },
        props: {
            apiKeys: Array,
        },
        data() {
            return {
                form: this.$inertia.form({
                    name: '',
                }),
            }
        },
        methods: {
            submit() {
                this.form.post(route('api-keys.store'), {
                    onSuccess: () => this.form.reset('name'),
                });
            }
        }
    }
</script>
