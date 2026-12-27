<template>
    <div class="space-y-6">
        <!-- Section 1: User Account & Credentials -->
        <div
            class="space-y-6 rounded-xl border border-[#e4e2dd] bg-white p-6 shadow-sm sm:p-8"
        >
            <div>
                <h2 class="text-base font-semibold text-[#1a1917]">
                    User Account & Credentials
                </h2>
                <p class="mt-0.5 text-xs text-[#73716b]">
                    Personal login credentials and contact information.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <!-- Full Name -->
                <div>
                    <label
                        for="name"
                        class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                    >
                        Full Name
                    </label>
                    <input
                        id="name"
                        v-model="form.name"
                        @change="form.validate('name')"
                        type="text"
                        placeholder="e.g. Alexandre Chen"
                        class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm transition-colors focus:ring-1 focus:outline-none"
                        :class="inputClass('name')"
                    />
                    <p
                        v-if="form.invalid('name')"
                        class="mt-1 text-xs text-red-600"
                    >
                        {{ form.errors.name }}
                    </p>
                </div>

                <!-- Email Address -->
                <div>
                    <label
                        for="email"
                        class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                    >
                        Email Address
                    </label>
                    <input
                        id="email"
                        v-model="form.email"
                        @change="form.validate('email')"
                        type="email"
                        placeholder="alexandre@fullwing.cloud"
                        class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm transition-colors focus:ring-1 focus:outline-none"
                        :class="inputClass('email')"
                    />
                    <p
                        v-if="form.invalid('email')"
                        class="mt-1 text-xs text-red-600"
                    >
                        {{ form.errors.email }}
                    </p>
                </div>

                <!-- Phone Number -->
                <div>
                    <label
                        for="phone_number"
                        class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                    >
                        Phone Number
                    </label>
                    <input
                        id="phone_number"
                        v-model="form.phone_number"
                        @change="form.validate('phone_number')"
                        type="tel"
                        placeholder="+234 802 345 6789"
                        class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm transition-colors focus:ring-1 focus:outline-none"
                        :class="inputClass('phone_number')"
                    />
                    <p
                        v-if="form.invalid('phone_number')"
                        class="mt-1 text-xs text-red-600"
                    >
                        {{ form.errors.phone_number }}
                    </p>
                </div>

                <!-- Location -->
                <div>
                    <label
                        for="location"
                        class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                    >
                        Location
                    </label>
                    <input
                        id="location"
                        v-model="form.location"
                        @change="form.validate('location')"
                        type="text"
                        placeholder="e.g. Lagos, Nigeria"
                        class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm transition-colors focus:ring-1 focus:outline-none"
                        :class="inputClass('location')"
                    />
                    <p
                        v-if="form.invalid('location')"
                        class="mt-1 text-xs text-red-600"
                    >
                        {{ form.errors.location }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 2: Professional Details -->
        <div
            class="space-y-6 rounded-xl border border-[#e4e2dd] bg-white p-6 shadow-sm sm:p-8"
        >
            <div>
                <h2 class="text-base font-semibold text-[#1a1917]">
                    Professional Profile
                </h2>
                <p class="mt-0.5 text-xs text-[#73716b]">
                    Highlight your industry focus, skills, portfolio, and
                    career background.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <!-- Industry -->
                <div v-if="showIndustryField">
                    <label
                        for="industry"
                        class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                    >
                        Industry
                    </label>
                    <select
                        v-if="showIndustryField"
                        id="industry"
                        v-model="form.industry"
                        @change="form.validate('industry')"
                        class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm transition-colors focus:ring-1 focus:outline-none"
                        :class="inputClass('industry')"
                    >
                        <option value="" disabled>
                            Select an industry
                        </option>
                        <option
                            v-for="category in jobCategories"
                            :key="category"
                            :value="category"
                        >
                            {{ category }}
                        </option>
                    </select>
                    <p
                        v-if="showIndustryField && form.invalid('industry')"
                        class="mt-1 text-xs text-red-600"
                    >
                        {{ form.errors.industry }}
                    </p>
                </div>

                <!-- Portfolio URL -->
                <div>
                    <label
                        for="portfolio_url"
                        class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                    >
                        Portfolio / Website URL
                    </label>
                    <input
                        id="portfolio_url"
                        v-model="form.portfolio_url"
                        @change="form.validate('portfolio_url')"
                        type="url"
                        placeholder="https://yourportfolio.com"
                        class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm transition-colors focus:ring-1 focus:outline-none"
                        :class="inputClass('portfolio_url')"
                    />
                    <p
                        v-if="form.invalid('portfolio_url')"
                        class="mt-1 text-xs text-red-600"
                    >
                        {{ form.errors.portfolio_url }}
                    </p>
                </div>
            </div>

            <!-- Skills -->
            <div>
                <label
                    for="skills_input"
                    class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                >
                    Skills
                </label>

                <div
                    class="flex w-full flex-wrap items-center gap-2 rounded-lg border bg-white px-3 py-2 text-sm transition-colors focus-within:ring-1"
                    :class="
                        form.invalid('skills')
                            ? 'border-red-500 focus-within:border-red-500 focus-within:ring-red-500'
                            : 'border-[#e4e2dd] focus-within:border-[#1a1917] focus-within:ring-[#1a1917]'
                    "
                >
                    <span
                        v-for="(skill, index) in form.skills"
                        :key="`${skill}-${index}`"
                        class="inline-flex items-center gap-1.5 rounded-md border border-[#e4e2dd] bg-[#fbfaf8] px-2.5 py-1 text-xs font-medium text-[#1a1917]"
                    >
                        {{ skill }}
                        <button
                            type="button"
                            @click="removeSkill(index)"
                            class="text-[#73716b] transition-colors hover:text-red-600 focus:outline-none"
                            :aria-label="`Remove ${skill}`"
                        >
                            &times;
                        </button>
                    </span>

                    <input
                        id="skills_input"
                        v-model="newSkill"
                        @keydown.enter.prevent="addSkill"
                        @keydown="handleSkillKeydown"
                        type="text"
                        placeholder="Type a skill and press Enter..."
                        class="min-w-[160px] flex-1 border-none bg-transparent p-1 text-sm focus:ring-0 focus:outline-none"
                    />
                </div>

                <p class="mt-1 text-[11px] text-[#73716b]">
                    Press Enter or comma to add a skill.
                </p>

                <p
                    v-if="form.invalid('skills')"
                    class="mt-1 text-xs text-red-600"
                >
                    {{ form.errors.skills }}
                </p>
            </div>

            <!-- Bio -->
            <div>
                <label
                    for="bio"
                    class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                >
                    Professional Bio
                </label>
                <textarea
                    id="bio"
                    v-model="form.bio"
                    @change="form.validate('bio')"
                    spellcheck="false"
                    rows="3"
                    placeholder="Write a concise summary about yourself, your expertise, and career goals..."
                    class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm transition-colors focus:ring-1 focus:outline-none"
                    :class="inputClass('bio')"
                ></textarea>
                <p
                    v-if="form.invalid('bio')"
                    class="mt-1 text-xs text-red-600"
                >
                    {{ form.errors.bio }}
                </p>
            </div>

            <!-- Work Experience -->
            <div>
                <label
                    for="work_experience"
                    class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                >
                    Work Experience
                </label>
                <textarea
                    id="work_experience"
                    v-model="form.work_experience"
                    @change="form.validate('work_experience')"
                    spellcheck="false"
                    rows="5"
                    placeholder="Detail your previous roles, responsibilities, and notable achievements..."
                    class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm transition-colors focus:ring-1 focus:outline-none"
                    :class="inputClass('work_experience')"
                ></textarea>
                <p
                    v-if="form.invalid('work_experience')"
                    class="mt-1 text-xs text-red-600"
                >
                    {{ form.errors.work_experience }}
                </p>
            </div>
        </div>
    </div>
</template>

<script lang="ts" setup>
import { ref } from 'vue';

const props = withDefaults(
  defineProps<{
    form: any;
    jobCategories: string[];
    showIndustryField?: boolean;
  }>(),
  {
    showIndustryField: true,
  }
);


const newSkill = ref('');

// Reusable input styling.
const inputClass = (field: string) => {
    return props.form.invalid(field)
        ? 'border-red-500 focus:border-red-500 focus:ring-red-500'
        : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]';
};

// Handle Enter and comma keyboard shortcuts.
const handleSkillKeydown = (event: KeyboardEvent) => {
    if (event.key === ',') {
        event.preventDefault();
        addSkill();
    }
};

// Add a new skill.
const addSkill = () => {
    const trimmed = newSkill.value.trim().replace(/,+$/, '').trim();

    if (!trimmed) return;

    if (!Array.isArray(props.form.skills)) {
        props.form.skills = [];
    }

    const alreadyExists = props.form.skills.some(
        (skill: string) =>
            skill.toLowerCase() === trimmed.toLowerCase(),
    );

    if (!alreadyExists) {
        props.form.skills.push(trimmed);
        props.form.validate('skills');
    }

    newSkill.value = '';
};

// Remove a skill.
const removeSkill = (index: number) => {
    if (
        index < 0 ||
        index >= props.form.skills.length
    ) {
        return;
    }

    props.form.skills.splice(index, 1);
    props.form.validate('skills');
};
</script>
