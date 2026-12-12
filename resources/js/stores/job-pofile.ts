import { defineStore } from 'pinia';
import { ref } from 'vue';
import { useForm } from 'laravel-precognition-vue';
import RegistrationController from '@/actions/App/Http/Controllers/RegistrationController';
import { pushNotificationErrors } from '@/composables/pushNotiVueNotifications';
import { router } from '@inertiajs/vue3';

export interface ProfileFormData {
    [key: string]: unknown;
    photo: string;
    location: string;
    work_experience: string;
    bio: string;
    industry: string;
    skills: string[];
    portfolioUrl: string;
}

const STEP_FIELDS: Record<number, (keyof ProfileFormData)[]> = {
    1: ['photo', 'location', 'bio'],
    2: ['industry', 'skills'],
    3: ['portfolioUrl'],
};

export const useProfileWizardStore = defineStore(
    'profileWizard',
    () => {
        // --- Navigation & Transient State ---
        const totalSteps = 3;
        const transitionName = ref<'slide-left' | 'slide-right'>('slide-left');
        const isSubmitting = ref(false);
        const newSkill = ref('');
        const pushNotificationErrorsComposable = pushNotificationErrors();

        // --- Persisted State ---
        const currentStep = ref(1);
        const formData = useForm<ProfileFormData>(
            'post',
            RegistrationController.storeJobSeekerRegistration.url(),
            {
                photo: '',
                location: '',
                bio: '',
                work_experience: '',
                industry: 'manufacturing & production',
                skills: [],
                portfolioUrl: '',
            },
        );

        // --- Photo & Skill Actions ---
        function setPhoto(file: File) {
            const reader = new FileReader();
            reader.onload = (e) => {
                formData.photo = (e.target?.result as string) ?? '';
            };
            reader.readAsDataURL(file);
        }

        function removePhoto() {
            formData.photo = '';
        }

        function addSkill() {
            const trimmed = newSkill.value.trim();
            if (!trimmed) return;
            if (!formData.skills.includes(trimmed)) {
                formData.skills.push(trimmed);
            }
            newSkill.value = '';
        }

        function removeSkill(skillToRemove: string) {
            formData.skills = formData.skills.filter(
                (s) => s !== skillToRemove,
            );
        }

        // --- Validation ---
        function notifyStepErrors(fields: (keyof ProfileFormData)[]) {
            for (const field of fields) {
                const fieldErrors = formData.errors[field];
                if (fieldErrors) {
                    pushNotificationErrorsComposable.push(fieldErrors);
                }
            }
        }

        async function validateStep(step: number): Promise<boolean> {
            const fields = STEP_FIELDS[step];
            if (!fields || fields.length === 0) return true;

            await Promise.allSettled(
                fields.map((field: any) =>
                    Promise.resolve(formData.validate(field)),
                ),
            );

            const hasErrors = fields.some((field: any) =>
                formData.invalid(field),
            );
            if (hasErrors) {
                notifyStepErrors(fields);
                return false;
            }

            return true;
        }

        // --- Navigation Actions ---
        async function goToStep(targetStep: number): Promise<boolean> {
            if (targetStep < 1 || targetStep > totalSteps) return false;
            if (targetStep === currentStep.value) return true;

            if (targetStep > currentStep.value) {
                for (let step = currentStep.value; step < targetStep; step++) {
                    const isValid = await validateStep(step);
                    if (!isValid) return false;
                }
                transitionName.value = 'slide-left';
            } else {
                transitionName.value = 'slide-right';
            }

            currentStep.value = targetStep;
            return true;
        }

        function nextStep(): Promise<boolean> {
            return goToStep(currentStep.value + 1);
        }

        function prevStep(): Promise<boolean> {
            return goToStep(currentStep.value - 1);
        }

        // --- Submit & Reset ---
        function clearSavedProgress() {
            currentStep.value = 1;
            transitionName.value = 'slide-left';
            newSkill.value = '';
            formData.reset();
            formData.industry = 'manufacturing & production';
            localStorage.removeItem('fullwing_profile_wizard');
        }

        async function submitSetup() {
            if (isSubmitting.value) return;
            isSubmitting.value = true;

            try {
                await formData.submit({
                    onSuccess: () => {
                        clearSavedProgress();
                        router.visit(
                            RegistrationController.redirectToJobSeekerDashboard.url(),
                            {
                                method: 'get',
                                preserveState: true,
                            },
                        );
                    },
                    onNotFound: () => {
                        pushNotificationErrorsComposable.push({
                            message: 'Something went wrong, try again later.',
                        });
                    },
                });
            } finally {
                isSubmitting.value = false;
            }
        }

        return {
            currentStep,
            totalSteps,
            transitionName,
            isSubmitting,
            newSkill,
            formData,
            setPhoto,
            removePhoto,
            addSkill,
            removeSkill,
            validateStep,
            goToStep,
            nextStep,
            prevStep,
            submitSetup,
            clearSavedProgress,
        };
    },
    {
        persist: true,
    },
);
