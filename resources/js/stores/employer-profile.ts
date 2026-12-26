import { defineStore } from 'pinia';
import { ref } from 'vue';
import { useForm } from 'laravel-precognition-vue';
import { router } from '@inertiajs/vue3';
import RegistrationController from '@/actions/App/Http/Controllers/RegistrationController';
import { pushNotificationErrors } from '@/composables/pushNotiVueNotifications';

const STEP_FIELDS: Record<number, Array<keyof FormFields>> = {
    1: ['companyName', 'companyDescription'],
    2: ['companyLocation', 'companyWebsite'],
};

interface FormFields {
    companyName: string;
    companyPhoto: string;
    companyLocation: string;
    companyDescription: string;
    companyWebsite: string;
}

export const useProfileWizardStore = defineStore(
    'employerProfileWizard',
    () => {
        const totalSteps = ref(2);
        const currentStep = ref(1);
        const transitionName = ref<'slide-left' | 'slide-right'>('slide-left');
        const isSubmitting = ref(false);
        const pushNotificationErrorsComposable = pushNotificationErrors();

        const formData = useForm<FormFields>(
            'post',
            RegistrationController.storeCreateCompanyProfile.url(),
            {
                companyName: '',
                companyPhoto: '',
                companyLocation: '',
                companyDescription: '',
                companyWebsite: '',
            },
        );

        formData.setValidationTimeout(300);

        // --- Actions: Photo Upload ---
        function setPhoto(file: File) {
            const reader = new FileReader();
            reader.onload = (e) => {
                formData.companyPhoto = (e.target?.result as string) ?? '';
            };
            reader.readAsDataURL(file);
        }

        function removePhoto() {
            formData.companyPhoto = '';
        }

        // --- Validation Helpers ---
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

        function validateStep(step: number): boolean {
            const fields = STEP_FIELDS[step];
            if (!fields || fields.length === 0) return true;

            // Trigger precognition validation for each field in the step
            for (const field of fields) {
                formData.validate(field);
            }

            if (hasErrorsFor(fields)) {
                pushNotificationErrorsComposable.push(errorsFor(fields));
                return false;
            }

            return true;
        }

        // --- Navigation Actions ---
        function goToStep(targetStep: number): boolean {
            if (targetStep > currentStep.value) {
                for (let step = currentStep.value; step < targetStep; step++) {
                    if (!validateStep(step)) return false;
                }
                transitionName.value = 'slide-left';
            } else {
                transitionName.value = 'slide-right';
            }

            currentStep.value = targetStep;
            return true;
        }

        function nextStep(): boolean {
            if (currentStep.value < totalSteps.value) {
                return goToStep(currentStep.value + 1);
            }
            return false;
        }

        function prevStep(): boolean {
            if (currentStep.value > 1) {
                return goToStep(currentStep.value - 1);
            }
            return false;
        }

        // --- Submission ---
        async function submitSetup() {
            if (isSubmitting.value) return;
            isSubmitting.value = true;

            try {
                await formData.submit({
                    onSuccess: () => {
                        router.visit(
                            RegistrationController.redirectToEmployerDashboard.url(),
                            {
                                method: 'get',
                                preserveState: true,
                            },
                        );
                    },
                    onValidationError: (response) => {
                        const errors = (response.data as any)?.errors ?? {};
                        const step1HasError = STEP_FIELDS[1].some(
                            (field) => field in errors,
                        );

                        if (step1HasError) {
                            transitionName.value = 'slide-right';
                            currentStep.value = 1;
                        }

                        pushNotificationErrorsComposable.push(
                            Object.keys(errors).length
                                ? errors
                                : {
                                      message:
                                          'Please check the form and try again.',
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

        function clearSavedProgress() {
            currentStep.value = 1;
            transitionName.value = 'slide-left';
            formData.reset();
            localStorage.removeItem('employerProfileWizard');
        }

        return {
            currentStep,
            totalSteps,
            transitionName,
            isSubmitting,
            formData,
            setPhoto,
            removePhoto,
            validateStep,
            goToStep,
            nextStep,
            prevStep,
            submitSetup,
            clearSavedProgress,
        };
    },
);
