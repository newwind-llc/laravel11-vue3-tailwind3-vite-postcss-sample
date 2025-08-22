<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const showModal = ref(false);

const form = useForm({
    name: '',
    email: '',
    phone: '',
    subject: '',
    message: ''
});

const submit = () => {
    form.post('/contact', {
        onSuccess: () => {
            showModal.value = true;
            form.reset();
        },
        onError: (errors) => {
            console.log(errors);
        }
    });
};

const closeModal = () => {
    showModal.value = false;
};
</script>

<template>
    <AppLayout title="ABC不動産株式会社 - トップページ">
        <!-- Hero Section -->
        <section class="bg-gradient-to-br from-blue-500 to-slate-800 text-white py-24 text-center">
            <div class="hero-content">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">信頼と実績の不動産サービス</h2>
                <p class="text-lg md:text-xl mb-8 opacity-90">お客様の理想の住まい探しを全力でサポートいたします</p>
                <Button 
                    variant="danger" 
                    size="lg" 
                    href="#contact"
                    type="a"
                    @click="$event => { $event.preventDefault(); document.querySelector('#contact').scrollIntoView({ behavior: 'smooth', block: 'start' }); }"
                >
                    お問い合わせはこちら
                </Button>
            </div>
        </section>

        <!-- Services Section -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-6xl mx-auto px-5">
                <h2 class="text-center text-3xl font-bold mb-12 text-slate-800">サービス内容</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-white p-8 rounded-lg shadow-md hover:transform hover:-translate-y-2 transition-transform duration-300">
                        <h3 class="text-slate-800 text-xl font-semibold mb-4">売買仲介</h3>
                        <p>マンション、戸建て、土地の売買仲介を行っております。豊富な物件情報でお客様のご希望に合う物件をご提案いたします。</p>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-md hover:transform hover:-translate-y-2 transition-transform duration-300">
                        <h3 class="text-slate-800 text-xl font-semibold mb-4">賃貸仲介</h3>
                        <p>賃貸マンション・アパートの仲介業務を行っております。初期費用のご相談から契約まで丁寧にサポートいたします。</p>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-md hover:transform hover:-translate-y-2 transition-transform duration-300">
                        <h3 class="text-slate-800 text-xl font-semibold mb-4">不動産管理</h3>
                        <p>オーナー様の大切な資産を適切に管理いたします。入居者募集から日常管理まで幅広く対応しております。</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-16 bg-white">
            <div class="max-w-6xl mx-auto px-5">
                <h2 class="text-center text-3xl font-bold mb-12 text-slate-800">お問い合わせ</h2>
                <form @submit.prevent="submit" class="max-w-2xl mx-auto">
                    <div class="mb-6">
                        <label for="name" class="block mb-2 font-bold text-slate-800">お名前 <span class="text-red-600">*</span></label>
                        <input 
                            type="text" 
                            id="name" 
                            v-model="form.name" 
                            required 
                            class="w-full px-4 py-3 border-2 rounded-md text-base focus:outline-none transition-colors duration-300"
                            :class="form.errors.name ? 'border-red-500' : 'border-gray-300 focus:border-blue-500'"
                        >
                        <div v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</div>
                    </div>
                    <div class="mb-6">
                        <label for="email" class="block mb-2 font-bold text-slate-800">メールアドレス <span class="text-red-600">*</span></label>
                        <input 
                            type="email" 
                            id="email" 
                            v-model="form.email" 
                            required 
                            class="w-full px-4 py-3 border-2 rounded-md text-base focus:outline-none transition-colors duration-300"
                            :class="form.errors.email ? 'border-red-500' : 'border-gray-300 focus:border-blue-500'"
                        >
                        <div v-if="form.errors.email" class="text-red-600 text-sm mt-1">{{ form.errors.email }}</div>
                    </div>
                    <div class="mb-6">
                        <label for="phone" class="block mb-2 font-bold text-slate-800">電話番号</label>
                        <input 
                            type="tel" 
                            id="phone" 
                            v-model="form.phone" 
                            class="w-full px-4 py-3 border-2 rounded-md text-base focus:outline-none transition-colors duration-300"
                            :class="form.errors.phone ? 'border-red-500' : 'border-gray-300 focus:border-blue-500'"
                        >
                        <div v-if="form.errors.phone" class="text-red-600 text-sm mt-1">{{ form.errors.phone }}</div>
                    </div>
                    <div class="mb-6">
                        <label for="subject" class="block mb-2 font-bold text-slate-800">お問い合わせ種別</label>
                        <select 
                            id="subject" 
                            v-model="form.subject" 
                            class="w-full px-4 py-3 border-2 rounded-md text-base focus:outline-none transition-colors duration-300"
                            :class="form.errors.subject ? 'border-red-500' : 'border-gray-300 focus:border-blue-500'"
                        >
                            <option value="">選択してください</option>
                            <option value="purchase">物件購入について</option>
                            <option value="sale">物件売却について</option>
                            <option value="rental">賃貸について</option>
                            <option value="management">不動産管理について</option>
                            <option value="other">その他</option>
                        </select>
                        <div v-if="form.errors.subject" class="text-red-600 text-sm mt-1">{{ form.errors.subject }}</div>
                    </div>
                    <div class="mb-6">
                        <label for="message" class="block mb-2 font-bold text-slate-800">お問い合わせ内容 <span class="text-red-600">*</span></label>
                        <textarea 
                            id="message" 
                            v-model="form.message" 
                            rows="5" 
                            required 
                            class="w-full px-4 py-3 border-2 rounded-md text-base focus:outline-none transition-colors duration-300"
                            :class="form.errors.message ? 'border-red-500' : 'border-gray-300 focus:border-blue-500'"
                        ></textarea>
                        <div v-if="form.errors.message" class="text-red-600 text-sm mt-1">{{ form.errors.message }}</div>
                    </div>
                    <Button 
                        type="submit" 
                        variant="primary" 
                        size="lg"
                        :disabled="form.processing"
                        :loading="form.processing"
                        class="w-full"
                    >
                        {{ form.processing ? '送信中...' : 'お問い合わせを送信' }}
                    </Button>
                </form>
            </div>
        </section>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click="closeModal">
            <div class="bg-white p-8 rounded-lg w-11/12 max-w-md mx-auto relative text-center" @click.stop>
                <button @click="closeModal" class="absolute top-4 right-4 text-gray-400 hover:text-black text-2xl font-bold">&times;</button>
                <h3 class="text-slate-800 mb-4 text-xl font-semibold">お問い合わせ完了</h3>
                <p class="mb-2">お問い合わせが完了いたしました。</p>
                <p>担当者より2営業日以内にご連絡させていただきます。</p>
            </div>
        </div>
    </AppLayout>
</template>