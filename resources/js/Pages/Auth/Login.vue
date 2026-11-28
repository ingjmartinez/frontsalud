<script setup>
import { ref } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import Checkbox from '../../Components/Checkbox.vue';
import InputError from '../../Components/InputError.vue';
import InputLabel from '../../Components/InputLabel.vue';
import TextInput from '../../Components/TextInput.vue';

const page = usePage();
const showPassword = ref(false);
const form = useForm({ email: '', password: '', remember: false });

function submit() {
    form.post(page.props.urls.login, { onFinish: () => form.reset('password') });
}
</script>

<template>
    <Head title="Iniciar sesión" />
    <main class="admin-login">
        <div class="admin-login__panel">
            <a :href="page.props.urls.landing" class="d-inline-block mb-4">
                <img src="/assets/images/landing/frontsalud/logo2.png" alt="Front Salud" width="96" height="96">
            </a>
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-sm-5">
                    <h1 class="h4 text-primary mb-2">Bienvenido a Front Salud</h1>
                    <p class="text-muted mb-4">Inicia sesión para acceder a la administración.</p>
                    <form @submit.prevent="submit">
                        <div class="mb-3">
                            <InputLabel for="email" value="Correo electrónico" />
                            <TextInput id="email" v-model="form.email" type="email" autocomplete="username" required autofocus :class="{ 'is-invalid': form.errors.email }" :aria-invalid="Boolean(form.errors.email)" aria-describedby="email-error" />
                            <InputError id="email-error" :message="form.errors.email" role="alert" />
                        </div>
                        <div class="mb-3">
                            <InputLabel for="password" value="Contraseña" />
                            <div class="input-group">
                                <TextInput id="password" v-model="form.password" :type="showPassword ? 'text' : 'password'" autocomplete="current-password" required :class="{ 'is-invalid': form.errors.password }" :aria-invalid="Boolean(form.errors.password)" aria-describedby="password-error" />
                                <button class="btn btn-outline-primary" type="button" :aria-label="showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'" :aria-pressed="showPassword" @click="showPassword = !showPassword">
                                    <i :class="showPassword ? 'ri-eye-off-line' : 'ri-eye-line'" aria-hidden="true"></i>
                                </button>
                            </div>
                            <InputError id="password-error" :message="form.errors.password" class="d-block" role="alert" />
                        </div>
                        <div class="form-check mb-4">
                            <Checkbox id="remember" v-model:checked="form.remember" class="form-check-input" />
                            <label class="form-check-label" for="remember">Mantener la sesión iniciada</label>
                        </div>
                        <button class="btn btn-primary w-100" type="submit" :disabled="form.processing">{{ form.processing ? 'Ingresando…' : 'Iniciar sesión' }}</button>
                    </form>
                </div>
            </div>
            <a :href="page.props.urls.landing" class="d-inline-block mt-4">← Volver al sitio web</a>
        </div>
    </main>
</template>
