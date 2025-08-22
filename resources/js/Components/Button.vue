<script setup>
import { computed } from 'vue';

const props = defineProps({
    variant: {
        type: String,
        default: 'primary',
        validator: (value) => ['primary', 'secondary', 'danger'].includes(value)
    },
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['sm', 'md', 'lg'].includes(value)
    },
    disabled: {
        type: Boolean,
        default: false
    },
    loading: {
        type: Boolean,
        default: false
    },
    type: {
        type: String,
        default: 'button'
    }
});

const emit = defineEmits(['click']);

const buttonClasses = computed(() => {
    const baseClasses = 'inline-block font-bold rounded-md transition-colors duration-300 text-center';
    
    const variantClasses = {
        primary: props.disabled || props.loading
            ? 'bg-gray-400 text-gray-700 cursor-not-allowed'
            : 'bg-blue-500 hover:bg-blue-600 text-white',
        secondary: props.disabled || props.loading
            ? 'bg-gray-400 text-gray-700 cursor-not-allowed'
            : 'bg-gray-500 hover:bg-gray-600 text-white',
        danger: props.disabled || props.loading
            ? 'bg-gray-400 text-gray-700 cursor-not-allowed'
            : 'bg-red-600 hover:bg-red-700 text-white'
    };
    
    const sizeClasses = {
        sm: 'px-4 py-2 text-sm',
        md: 'px-6 py-3 text-base',
        lg: 'px-8 py-4 text-lg'
    };
    
    return [
        baseClasses,
        variantClasses[props.variant],
        sizeClasses[props.size]
    ].join(' ');
});

const handleClick = (event) => {
    if (props.disabled || props.loading) {
        event.preventDefault();
        return;
    }
    
    // type="submit"の場合は、clickイベントをemitせずに、ネイティブのsubmit動作を許可
    if (props.type === 'submit') {
        return; // フォームのsubmitイベントが自動的に発火される
    }
    
    emit('click', event);
};
</script>

<template>
    <component
        :is="type === 'submit' ? 'button' : (type === 'button' ? 'button' : 'a')"
        :type="(type === 'submit' || type === 'button') ? type : undefined"
        :disabled="(type === 'submit' || type === 'button') && (disabled || loading)"
        :class="buttonClasses"
        @click="handleClick"
        v-bind="$attrs"
    >
        <span v-if="loading">{{ size === 'lg' ? '送信中...' : '処理中...' }}</span>
        <slot v-else />
    </component>
</template>