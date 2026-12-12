import { defineStore } from "pinia";
import { ref, reactive, computed } from "vue";
import { useForm } from "laravel-precognition-vue";
import RegistrationController from "@/actions/App/Http/Controllers/RegistrationController";
import { pushNotificationErrors } from "@/composables/pushNotiVueNotifications";
import { router } from "@inertiajs/vue3";

export const useProfileWizardStore = defineStore(
    "employerProfileWizard",
    () => {
        // --- Navigation & Transient State (Not Persisted) ---
        const totalSteps = 2;
        const transitionName = ref<"slide-left" | "slide-right">("slide-left");
        const isSubmitting = ref(false);
        const pushNotificationErrorsComposable = pushNotificationErrors();

        // --- Persisted State ---
        const currentStep = ref(1);
        const stepValidationFields = [
            ["companyName", "companyPhoto", "companyLocation"],
            ["companyDescription", "companyWebsite"],
        ];
        const formData = useForm(
            "post",
            RegistrationController.storeCreateCompanyProfile.url(),
            {
                companyName: "helllo",
                companyPhoto: "",
                companyLocation: "",
                companyDescription: "",
                companyWebsite: "",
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
            formData.companyPhoto = "";
        }

        function validateStep1() {
            // Trigger validation for the specific fields
            // formData.validate("companyName");
            // formData.validate("companyPhoto");
            // formData.validate("companyLocation");

            // Check if any of these fields have errors
            // const step1Fields = [
            //     "companyName",
            //     "companyLocation",
            //     "companyPhoto",
            // ];
            // const hasErrors = step1Fields.some((field: any) =>
            //     formData.invalid(field),
            // );

            // if (hasErrors) {
            //     for (const [field, errors] of Object.entries(formData.errors)) {
            //         pushNotificationErrorsComposable.push(errors);
            //     }

            //     return false;
            // }
            return true;
        }
        function validateStep2() {
            // Trigger validation for the specific fields
            formData.validate("companyDescription");
            formData.validate("companyWebsite");

            // Check if any of these fields have errors
            const step1Fields = [
                "companyName",
                "companyLocation",
                "companyPhoto",
            ];
            const hasErrors = step1Fields.some((field: any) =>
                formData.invalid(field),
            );

            if (hasErrors) {
                for (const [field, errors] of Object.entries(formData.errors)) {
                    pushNotificationErrorsComposable.push(errors);
                }

                return false;
            }
            return true;
        }

        // --- Navigation Actions ---
        function goToStep(targetStep: number): boolean {
            if (targetStep === currentStep.value) return true;

            if (targetStep > currentStep.value) {
                if (currentStep.value === 1 && !validateStep1()) return false;
                // if (currentStep.value === 2 && !validateStep2()) return false;
                transitionName.value = "slide-left";
            } else {
                transitionName.value = "slide-right";
            }

            currentStep.value = targetStep;
            return true;
        }

        function nextStep(): boolean {
            if (currentStep.value < totalSteps) {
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

        async function submitSetup() {
            // formData.validate("companyName");
            // formData.validate("companyPhoto");
            // formData.validate("companyLocation");
            // formData.validate("companyDescription");
            // formData.validate("companyWebsite");
            // const stepsToValidate = [
            //     "companyName",
            //     "companyLocation",
            //     "companyPhoto",
            //     "companyDescription",
            //     "companyWebsite",
            // ];
            // const hasErrors = stepsToValidate.some((field: any) =>
            //     formData.invalid(field),
            // );

            // if (hasErrors) {
            //     for (const [field, errors] of Object.entries(formData.errors)) {
            //         pushNotificationErrorsComposable.push(errors);
            //     }
            // }
            formData.submit({
                onSuccess: () => {
                    router.visit(
                        RegistrationController.redirectToEmployerDashboard.url(),
                        {
                            method: "get",
                            preserveState: true,
                        },
                    );
                },

                onNotFound: () => {
                    pushNotificationErrorsComposable.push({
                        message: "Something went wrong try again later.",
                    });
                },
            });
        }

        function clearSavedProgress() {
            currentStep.value = 1;
            transitionName.value = "slide-left";
            formData.companyName = "";
            formData.companyLocation = "";
            formData.companyPhoto = "";
            formData.companyWebsite = "";
            localStorage.removeItem("employerProfileWizard");
        }

        return {
            currentStep,
            totalSteps,
            transitionName,
            isSubmitting,
            formData,
            setPhoto,
            removePhoto,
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
