<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

defineProps({
    title: String,
});

const showModal = ref(false);

const closeModal = () => {
    showModal.value = false;
};

const openModal = () => {
    showModal.value = true;
};

const handleSmoothScroll = (event, target) => {
    event.preventDefault();
    const element = document.querySelector(target);
    if (element) {
        element.scrollIntoView({
            behavior: 'smooth',
            block: 'start',
        });
    }
};

// Provide modal functions to child components
defineExpose({
    openModal,
    closeModal
});

onMounted(() => {
    // Handle contact form submissions globally
    const handleFormSubmit = (event) => {
        if (event.target.matches('.contact-form')) {
            event.preventDefault();
            showModal.value = true;
            event.target.reset();
        }
    };

    // Handle clicks outside modal
    const handleWindowClick = (e) => {
        if (e.target.classList.contains('modal-overlay')) {
            closeModal();
        }
    };

    document.addEventListener('submit', handleFormSubmit);
    window.addEventListener('click', handleWindowClick);

    // Cleanup
    return () => {
        document.removeEventListener('submit', handleFormSubmit);
        window.removeEventListener('click', handleWindowClick);
    };
});
</script>

<template>
    <div>
        <Head>
            <title>{{ title }}</title>
        </Head>

        <!-- Header -->
        <header class="bg-slate-800 text-white py-4 sticky top-0 z-50 shadow-md">
            <div class="max-w-6xl mx-auto px-5 flex justify-between items-center">
                <div class="logo">
                    <h1 class="text-2xl font-bold">ABC不動産株式会社</h1>
                </div>
                <nav class="nav">
                    <ul class="flex gap-8">
                        <li><Link href="/" class="text-white hover:text-blue-400 font-medium transition-colors duration-300">ホーム</Link></li>
                        <li><Link href="/about" class="text-white hover:text-blue-400 font-medium transition-colors duration-300">会社概要</Link></li>
                        <li><a href="#contact" @click="handleSmoothScroll($event, '#contact')" class="text-white hover:text-blue-400 font-medium transition-colors duration-300">お問い合わせ</a></li>
                    </ul>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <slot />
        </main>

        <!-- Footer -->
        <footer class="bg-slate-800 text-white py-8">
            <div class="max-w-6xl mx-auto px-5">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-4">
                    <div class="md:col-span-2">
                        <h3 class="text-blue-400 mb-4 text-lg font-semibold">ABC不動産株式会社</h3>
                        <p class="mb-2">〒100-0001 東京都千代田区千代田1-1-1</p>
                        <p class="mb-2">TEL: 03-1234-5678 / FAX: 03-1234-5679</p>
                        <p>営業時間: 9:00-18:00（土日祝除く）</p>
                    </div>
                    <div>
                        <ul class="space-y-2">
                            <li><Link href="/" class="text-white hover:text-blue-400 transition-colors duration-300">ホーム</Link></li>
                            <li><Link href="/about" class="text-white hover:text-blue-400 transition-colors duration-300">会社概要</Link></li>
                            <li><a href="#contact" @click="handleSmoothScroll($event, '#contact')" class="text-white hover:text-blue-400 transition-colors duration-300">お問い合わせ</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-slate-700 pt-4 text-center opacity-80">
                    <p>&copy; 2024 ABC不動産株式会社. All rights reserved.</p>
                </div>
            </div>
        </footer>

        <!-- Modal -->
        <div v-if="showModal" class="modal-overlay fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white p-8 rounded-lg w-11/12 max-w-md mx-auto relative text-center">
                <button @click="closeModal" class="absolute top-4 right-4 text-gray-400 hover:text-black text-2xl font-bold">&times;</button>
                <h3 class="text-slate-800 mb-4 text-xl font-semibold">お問い合わせ完了</h3>
                <p class="mb-2">お問い合わせが完了いたしました。</p>
                <p>担当者より2営業日以内にご連絡させていただきます。</p>
            </div>
        </div>
    </div>
</template>