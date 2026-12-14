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

        formData.setValidationTimeout(300);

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
        // Ask the server to validate only these fields and wait for the answer.
        // (`formData.validate(field)` returns immediately and skips fields that
        // still hold their initial value, so it cannot be awaited.)
        function validateFields(fields: string[]): Promise<boolean> {
            return new Promise((resolve) => {
                let settled = false;
                let failed = false;

                const finish = () => {
                    if (settled) return;
                    settled = true;
                    clearTimeout(safety);
                    resolve(!failed && !hasErrorsFor(fields));
                };
                const safety = setTimeout(() => {
                    failed = true;
                    finish();
                }, 8000);

                formData.validate({
                    only: fields,
                    onValidationError: () => {
                        failed = true;
                    },
                    onFinish: finish,
                });
            });
        }

        function errorsFor(fields: string[]) {
            return Object.fromEntries(
                Object.entries(formData.errors).filter(([key]) =>
                    fields.includes(key.split('.')[0]),
                ),
            );
        }

        function hasErrorsFor(fields: string[]) {
            return Object.keys(errorsFor(fields)).length > 0;
        }

        async function validateStep(step: number): Promise<boolean> {
            const fields = STEP_FIELDS[step];
            if (!fields || fields.length === 0) return true;

            const isValid = await validateFields(fields as string[]);
            if (!isValid) {
                const errors = errorsFor(fields as string[]);
                pushNotificationErrorsComposable.push(
                    Object.keys(errors).length
                        ? errors
                        : {
                              message:
                                  'Could not validate this step. Please try again.',
                          },
                );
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
            console.log(formData)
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
