<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

type Project = {
    id: number;
    title: string;
    description: string;
    category: string | null;
    project_url: string | null;
};

const props = defineProps<{
    projects: Project[];
}>();

const addFormKey = ref(0);
const editingProject = ref<Project | null>(null);
const editForm = ref({
    title: '',
    description: '',
    category: '',
    project_url: '',
});

function addProject(values: Record<string, string>) {
    router.post('/projects', values, {
        onSuccess: () => {
            addFormKey.value += 1;
        },
    });
}

function startEditing(project: Project) {
    editingProject.value = project;
    editForm.value = {
        title: project.title,
        description: project.description,
        category: project.category ?? '',
        project_url: project.project_url ?? '',
    };
}

function cancelEditing() {
    editingProject.value = null;
}

function saveProject() {
    if (!editingProject.value) return;

    router.put(`/projects/${editingProject.value.id}`, editForm.value, {
        onSuccess: () => {
            editingProject.value = null;
        },
    });
}

function deleteProject(project: Project) {
    if (!window.confirm(`Delete "${project.title}"?`)) return;

    router.delete(`/projects/${project.id}`);
}
</script>

<template>
    <Head title="Manage Projects" />

    <main class="space-y-8 p-6 text-gray-900">
        <h1 class="text-2xl font-semibold">Manage Projects</h1>

        <section
            class="manage-form space-y-4 rounded-lg bg-white p-6 text-gray-900"
        >
            <h2 class="text-lg font-medium">Add a project</h2>

            <FormKit
                :key="addFormKey"
                type="form"
                submit-label="Add project"
                @submit="addProject"
            >
                <FormKit
                    type="text"
                    name="title"
                    label="Project title"
                    validation="required|length:1,255"
                />

                <FormKit
                    type="textarea"
                    name="description"
                    label="Description"
                    validation="required|length:1,5000"
                />

                <FormKit type="text" name="category" label="Category" />

                <FormKit
                    type="url"
                    name="project_url"
                    label="Project URL"
                />
            </FormKit>
        </section>

        <section class="space-y-4">
            <h2 class="text-lg font-medium">Saved projects</h2>

            <p v-if="props.projects.length === 0" class="text-gray-600">
                No projects have been added yet.
            </p>

            <article
                v-for="project in props.projects"
                :key="project.id"
                class="space-y-4 rounded-lg bg-white p-6 text-gray-900"
            >
                <template v-if="editingProject?.id === project.id">
                    <form class="space-y-4" @submit.prevent="saveProject">
                        <label class="block">
                            <span class="mb-1 block">Project title</span>
                            <input
                                v-model="editForm.title"
                                class="w-full rounded border border-gray-300 p-2"
                                required
                                maxlength="255"
                            />
                        </label>

                        <label class="block">
                            <span class="mb-1 block">Description</span>
                            <textarea
                                v-model="editForm.description"
                                class="w-full rounded border border-gray-300 p-2"
                                required
                                maxlength="5000"
                            ></textarea>
                        </label>

                        <label class="block">
                            <span class="mb-1 block">Category</span>
                            <input
                                v-model="editForm.category"
                                class="w-full rounded border border-gray-300 p-2"
                            />
                        </label>

                        <label class="block">
                            <span class="mb-1 block">Project URL</span>
                            <input
                                v-model="editForm.project_url"
                                class="w-full rounded border border-gray-300 p-2"
                                type="url"
                            />
                        </label>

                        <div class="flex gap-3">
                            <button
                                type="submit"
                                class="rounded bg-blue-700 px-4 py-2 text-white"
                            >
                                Save changes
                            </button>

                            <button
                                type="button"
                                class="rounded border border-gray-400 px-4 py-2"
                                @click="cancelEditing"
                            >
                                Cancel
                            </button>
                        </div>
                    </form>
                </template>

                <template v-else>
                    <h3 class="text-lg font-semibold">{{ project.title }}</h3>
                    <p>{{ project.description }}</p>

                    <p v-if="project.category">
                        Category: {{ project.category }}
                    </p>

                    <a
                        v-if="project.project_url"
                        :href="project.project_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-blue-700 underline"
                    >
                        View project
                    </a>

                    <div class="flex gap-3">
                        <button
                            type="button"
                            class="rounded bg-gray-800 px-4 py-2 text-white"
                            @click="startEditing(project)"
                        >
                            Edit
                        </button>

                        <button
                            type="button"
                            class="rounded bg-red-700 px-4 py-2 text-white"
                            @click="deleteProject(project)"
                        >
                            Delete
                        </button>
                    </div>
                </template>
            </article>
        </section>
    </main>
</template>

<style scoped>
.manage-form :deep(input),
.manage-form :deep(textarea) {
    display: block;
    width: 100%;
    padding: 0.5rem;
    color: #111827;
    background: #ffffff;
    border: 1px solid #9ca3af;
    border-radius: 0.375rem;
}

.manage-form :deep(.formkit-outer) {
    margin-bottom: 1rem;
}
</style>