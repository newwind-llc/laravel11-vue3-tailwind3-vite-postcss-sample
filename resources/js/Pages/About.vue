<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
</script>

<template>
    <AppLayout title="会社概要 - ABC不動産株式会社">
        <!-- Page Header -->
        <section class="bg-slate-700 text-white py-12 text-center">
            <div class="max-w-6xl mx-auto px-5">
                <h1 class="text-4xl font-bold mb-2">会社概要</h1>
                <p class="text-lg">ABC不動産株式会社について</p>
            </div>
        </section>

        <!-- Company Info -->
        <section class="py-16">
            <div class="max-w-6xl mx-auto px-5">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                    <div class="company-details">
                        <h2 class="text-slate-800 text-2xl font-bold mb-6">会社情報</h2>
                        <table class="w-full border-collapse">
                            <tr class="border-b border-gray-300">
                                <th class="bg-gray-50 p-4 text-left font-bold text-slate-800 w-1/3">会社名</th>
                                <td class="p-4 text-left">ABC不動産株式会社</td>
                            </tr>
                            <tr class="border-b border-gray-300">
                                <th class="bg-gray-50 p-4 text-left font-bold text-slate-800">設立</th>
                                <td class="p-4 text-left">1995年4月1日</td>
                            </tr>
                            <tr class="border-b border-gray-300">
                                <th class="bg-gray-50 p-4 text-left font-bold text-slate-800">資本金</th>
                                <td class="p-4 text-left">5,000万円</td>
                            </tr>
                            <tr class="border-b border-gray-300">
                                <th class="bg-gray-50 p-4 text-left font-bold text-slate-800">代表取締役</th>
                                <td class="p-4 text-left">田中 太郎</td>
                            </tr>
                            <tr class="border-b border-gray-300">
                                <th class="bg-gray-50 p-4 text-left font-bold text-slate-800">従業員数</th>
                                <td class="p-4 text-left">25名</td>
                            </tr>
                            <tr class="border-b border-gray-300">
                                <th class="bg-gray-50 p-4 text-left font-bold text-slate-800">所在地</th>
                                <td class="p-4 text-left">〒100-0001 東京都千代田区千代田1-1-1<br>ABCビル3階</td>
                            </tr>
                            <tr class="border-b border-gray-300">
                                <th class="bg-gray-50 p-4 text-left font-bold text-slate-800">電話番号</th>
                                <td class="p-4 text-left">03-1234-5678</td>
                            </tr>
                            <tr class="border-b border-gray-300">
                                <th class="bg-gray-50 p-4 text-left font-bold text-slate-800">FAX番号</th>
                                <td class="p-4 text-left">03-1234-5679</td>
                            </tr>
                            <tr class="border-b border-gray-300">
                                <th class="bg-gray-50 p-4 text-left font-bold text-slate-800">営業時間</th>
                                <td class="p-4 text-left">9:00-18:00（土日祝除く）</td>
                            </tr>
                            <tr class="border-b border-gray-300">
                                <th class="bg-gray-50 p-4 text-left font-bold text-slate-800">免許番号</th>
                                <td class="p-4 text-left">東京都知事(5)第12345号</td>
                            </tr>
                        </table>
                    </div>
                    <div class="company-message">
                        <h2 class="text-slate-800 text-2xl font-bold mb-6">代表メッセージ</h2>
                        <div class="message-content">
                            <p class="mb-4 leading-relaxed">ABC不動産株式会社は、1995年の設立以来、お客様の大切な不動産取引をサポートしてまいりました。</p>
                            <p class="mb-4 leading-relaxed">「信頼」「誠実」「迅速」をモットーに、お客様一人ひとりのニーズに合わせたきめ細やかなサービスを提供しております。</p>
                            <p class="mb-4 leading-relaxed">不動産は人生における大きな買い物です。私たちは、お客様が安心してお取引いただけるよう、豊富な経験と専門知識を活かし、最適なご提案をさせていただきます。</p>
                            <p class="mb-4 leading-relaxed">今後も地域に根ざした不動産会社として、皆様のお役に立てるよう努めてまいります。</p>
                            <div class="signature mt-8 text-right">
                                <p class="font-bold">代表取締役 田中 太郎</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Business Areas -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-6xl mx-auto px-5">
                <h2 class="text-center text-3xl font-bold mb-12 text-slate-800">事業内容</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="bg-white p-8 rounded-lg shadow-md">
                        <h3 class="text-slate-800 mb-4 text-lg font-semibold">不動産売買仲介</h3>
                        <ul class="space-y-2">
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                新築・中古マンション売買
                            </li>
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                戸建住宅売買
                            </li>
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                土地売買
                            </li>
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                投資用不動産売買
                            </li>
                        </ul>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-md">
                        <h3 class="text-slate-800 mb-4 text-lg font-semibold">不動産賃貸仲介</h3>
                        <ul class="space-y-2">
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                賃貸マンション・アパート仲介
                            </li>
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                事務所・店舗仲介
                            </li>
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                駐車場仲介
                            </li>
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                定期借家契約
                            </li>
                        </ul>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-md">
                        <h3 class="text-slate-800 mb-4 text-lg font-semibold">不動産管理</h3>
                        <ul class="space-y-2">
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                賃貸管理業務
                            </li>
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                建物管理業務
                            </li>
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                入居者募集
                            </li>
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                家賃集金代行
                            </li>
                        </ul>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-md">
                        <h3 class="text-slate-800 mb-4 text-lg font-semibold">不動産コンサルティング</h3>
                        <ul class="space-y-2">
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                不動産投資相談
                            </li>
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                資産活用提案
                            </li>
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                相続対策相談
                            </li>
                            <li class="relative pl-4">
                                <span class="absolute left-0 text-blue-500 font-bold">•</span>
                                税務相談
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </AppLayout>
</template>