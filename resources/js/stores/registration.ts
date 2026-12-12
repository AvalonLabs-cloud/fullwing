import { defineStore } from 'pinia';
import { reactive } from 'vue';

interface RegistrationForm {
    fullName: string;
    email: string;
    countryCode: string;
    phoneNumber: string;
    password: string;
}

export const useRegistrationStore = defineStore(
    'registration',
    () => {
        const form = reactive<RegistrationForm>({
            fullName: '',
            email: '',
            countryCode: '+234',
            phoneNumber: '',
            password: '',
        });

        function resetForm() {
            Object.assign(form, {
                fullName: '',
                email: '',
                countryCode: '+234',
                phoneNumber: '',
                password: '',
            });
        }

        function isFormValid(form: Record<string, any>): boolean {
            return Object.values(form).every((value) => {
                return typeof value === 'string'
                    ? value.trim() !== ''
                    : !!value;
            });
        }

        return {
            form,
            resetForm,
            isFormValid,
        };
    },
    {
        persist: true,
    },
);
