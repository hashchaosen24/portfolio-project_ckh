<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const skills = [
    'HTML5',
    'CSS3',
    'JavaScript',
    'Git & GitHub',
    'Responsive Design',
    'Web Accessibility',
];

const contactFormKey = ref(0);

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

function submitContact(values: Record<string, string>) {
    router.post('/contact', values, {
        onSuccess: () => {
            contactFormKey.value += 1;
        },
    });
}
</script>

<template>
    <Head title="My Portfolio" />

    <main class="portfolio">
        <nav class="navigation" aria-label="Main navigation">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
        </nav>

        <section id="home" class="hero">
            <img
                class="profile-image"
                src="/images/Image-1.jpg"
                alt="Portrait of Damian Cabilogan"
            />

            <div>
                <p class="eyebrow">Aspiring Web Developer</p>
                <h1>Hi, I'm Damian III M. Cabilogan</h1>
                <p>I enjoy creating simple, useful, and accessible websites.</p>
                <a class="button" href="#about">Learn more about me</a>
            </div>
        </section>

        <section id="about" class="section">
            <h2>About Me</h2>
            <p>
                I am an Information Systems student building my skills in web
                development and design.
            </p>
        </section>

        <section id="skills" class="section">
            <h2>Skills</h2>
            <ul class="skills">
                <li v-for="skill in skills" :key="skill">{{ skill }}</li>
            </ul>
        </section>

        <section id="projects" class="section">
            <h2>Projects</h2>

            <div v-if="props.projects.length" class="project-grid">
                <article
                    v-for="project in props.projects"
                    :key="project.id"
                    class="project-card"
                >
                    <p v-if="project.category" class="project-category">
                        {{ project.category }}
                    </p>

                    <h3>{{ project.title }}</h3>
                    <p>{{ project.description }}</p>

                    <a
                        v-if="project.project_url"
                        :href="project.project_url"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        View project
                    </a>
                </article>
            </div>

            <p v-else>No projects have been added yet.</p>
        </section>

        <section id="contact" class="section contact-form">
            <h2>Contact Me</h2>
            <p>Send me a message using the form below.</p>

            <FormKit
                :key="contactFormKey"
                type="form"
                submit-label="Send message"
                @submit="submitContact"
            >
                <FormKit
                    type="text"
                    name="name"
                    label="Your name"
                    validation="required|length:1,255"
                />

                <FormKit
                    type="email"
                    name="email"
                    label="Your email"
                    validation="required|email|length:1,255"
                />

                <FormKit
                    type="textarea"
                    name="message"
                    label="Message"
                    validation="required|length:1,5000"
                />
            </FormKit>
        </section>
    </main>
</template>

<style scoped>
:global(html) {
    scroll-behavior: smooth;
}

.portfolio {
    min-height: 100vh;
    padding: 24px;
    color: #1e1b1b;
    background: #f4f1ed url('/images/bgimg2.jpg') center / cover fixed;
    font-family: Arial, Helvetica, sans-serif;
}

.navigation,
.section,
.hero {
    width: min(100%, 900px);
    margin: 0 auto 24px;
    padding: 24px;
    border-radius: 12px;
    background: rgb(255 255 255 / 90%);
}

.navigation {
    display: flex;
    justify-content: center;
    gap: 24px;
}

.navigation a {
    color: inherit;
    text-decoration: none;
}

.hero {
    display: flex;
    align-items: center;
    gap: 28px;
    min-height: 280px;
}

.profile-image {
    width: 150px;
    height: 150px;
    flex: 0 0 auto;
    border-radius: 50%;
    object-fit: cover;
}

.eyebrow {
    color: #765151;
    font-weight: 700;
}

h1 {
    margin: 8px 0;
    font-size: clamp(2rem, 5vw, 3rem);
}

h2 {
    margin-top: 0;
}

.button {
    display: inline-block;
    margin-top: 8px;
    padding: 10px 16px;
    border-radius: 6px;
    color: white;
    background: #222;
    text-decoration: none;
}

.skills {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    padding: 0;
    list-style: none;
}

.skills li {
    padding: 8px 12px;
    border-radius: 6px;
    color: white;
    background: #222;
}

.project-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
}

.project-card {
    padding: 18px;
    border-radius: 8px;
    background: white;
}

.project-card h3 {
    margin: 6px 0;
}

.project-category {
    color: #765151;
    font-weight: 700;
}

.contact-form :deep(input),
.contact-form :deep(textarea) {
    display: block;
    width: 100%;
    padding: 10px;
    color: #1e1b1b;
    background: white;
    border: 1px solid #9ca3af;
    border-radius: 6px;
}

.contact-form :deep(.formkit-outer) {
    margin-bottom: 16px;
}

@media (max-width: 600px) {
    .portfolio {
        padding: 12px;
    }

    .navigation {
        flex-wrap: wrap;
        gap: 12px;
    }

    .hero {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
