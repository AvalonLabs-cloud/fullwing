import { defineStore } from 'pinia';
import { ref } from 'vue';
import { useForm } from 'laravel-precognition-vue';
import RegistrationController from '@/actions/App/Http/Controllers/RegistrationController';
import { pushNotificationErrors } from '@/composables/pushNotiVueNotifications';
import { router } from '@inertiajs/vue3';

const STEP_FIELDS: Record<number, string[]> = {
    1: ['companyName', 'companyPhoto', 'companyLocation'],
    2: ['companyDescription', 'companyWebsite'],
};

export const useProfileWizardStore = defineStore(
    'employerProfileWizard',
    () => {
        // --- Navigation & Transient State (Not Persisted) ---
        const totalSteps = ref(2);
        const transitionName = ref<'slide-left' | 'slide-right'>('slide-left');
        const isSubmitting = ref(false);
        const pushNotificationErrorsComposable = pushNotificationErrors();

        // --- Persisted State ---
        const currentStep = ref(1);
        const formData = useForm(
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

        // --- Actions: Photo Upload ---
        // Note: If persisting photoUrl across tab closes/refreshes, convert files to Base64 data URLs
        function setPhoto(file: File) {
            const reader = new FileReader();
            reader.onload = (e) => {
                formData.companyPhoto = e.target?.result as string;
            };
            reader.readAsDataURL(file);
        }

        function removePhoto() {
            formData.companyPhoto = '';
        }

        formData.setValidationTimeout(300);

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

            const isValid = await validateFields(fields);
            if (!isValid) {
                const errors = errorsFor(fields);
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
            if (targetStep === currentStep.value) return true;

            if (targetStep > currentStep.value) {
                for (let step = currentStep.value; step < targetStep; step++) {
                    if (!(await validateStep(step))) return false;
                }
                transitionName.value = 'slide-left';
            } else {
                transitionName.value = 'slide-right';
            }

            currentStep.value = targetStep;
            return true;
        }

        function nextStep(): Promise<boolean> {
            if (currentStep.value < totalSteps) {
                return goToStep(currentStep.value + 1);
            }
            return Promise.resolve(false);
        }

        function prevStep(): Promise<boolean> {
            if (currentStep.value > 1) {
                return goToStep(currentStep.value - 1);
            }
            return Promise.resolve(false);
        }

        async function submitSetup() {
            if (isSubmitting.value) return;
            isSubmitting.value = true;

            try {
                // Validate every step before submitting; jump back to the
                // first step that has errors.
                for (let step = 1; step <= totalSteps; step++) {
                    if (!(await validateStep(step))) {
                        transitionName.value = 'slide-right';
                        currentStep.value = step;
                        return;
                    }
                }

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
                        pushNotificationErrorsComposable.push(
                            (response.data as any)?.errors ?? {
                                message: 'Please check the form and try again.',
                            },
                        );
                    },
                    onNotFound: () => {
                        pushNotificationErrorsComposable.push({
                            message: 'Something went wrong try again later.',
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
            formData.companyName = '';
            formData.companyLocation = '';
            formData.companyDescription = '';
            formData.companyPhoto = '';
            formData.companyWebsite = '';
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
    {
        // Pinia Persistedstate Configuration
        persist: true,
    },
);
