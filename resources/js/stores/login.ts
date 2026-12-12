import { defineStore } from "pinia";
import { reactive } from "vue";

interface RegistrationForm {
    email: string;
    password: string;
}

export const useLoginStore = defineStore(
    "login",
    () => {
        const form = reactive<RegistrationForm>({
            email: "",
            password: "",
        });

        function resetForm() {
            Object.assign(form, {
                email: "",
                password: "",
            });
        }

        function isFormValid(form: Record<string, any>): boolean {
            return Object.values(form).every((value) => {
                return typeof value === "string"
                    ? value.trim() !== ""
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
