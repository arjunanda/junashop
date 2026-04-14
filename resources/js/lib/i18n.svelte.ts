import { translations, type Language } from './translations';

class I18n {
    lang = $state<Language>('id');
    
    t = $derived(translations[this.lang]);
    
    setLang(l: Language) {
        this.lang = l;
    }
}

export const i18n = new I18n();
