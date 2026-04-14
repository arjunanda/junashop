import { writable } from 'svelte/store';

export type Language = 'en' | 'id';

export const language = writable<Language>('id');

export const translations = {
    en: {
        welcome: 'Hello,',
        balance: 'AVAILABLE_CAPITAL',
        coins: 'JUNA_COINS',
        deposit: 'Deposit',
        withdraw: 'Withdraw',
        services: 'CORE SERVICES',
        popular: 'MOST_POPULAR',
        get_now: 'GET_NOW',
        promo: 'PROMO_ACTIVE',
        history: 'TRANSACTION_LOGS',
        profile: 'PROFILE_SYSTEM',
        logout: 'REVOKE_ACCESS_LOGOUT',
        lang_settings: 'LANGUAGE_PREFERENCE',
        earned: 'EARNED',
        secure: 'SECURE'
    },
    id: {
        welcome: 'Halo,',
        balance: 'MODAL_TERSEDIA',
        coins: 'KOIN_JUNA',
        deposit: 'Isi Saldo',
        withdraw: 'Tarik Tunai',
        services: 'LAYANAN UTAMA',
        popular: 'PALING POPULER',
        get_now: 'BELI_SEKARANG',
        promo: 'PROMO_AKTIF',
        history: 'LOG_TRANSAKSI',
        profile: 'SISTEM_PROFIL',
        logout: 'KELUAR_SISTEM',
        lang_settings: 'PENGATURAN_BAHASA',
        earned: 'DAPAT',
        secure: 'AMAN'
    }
};
