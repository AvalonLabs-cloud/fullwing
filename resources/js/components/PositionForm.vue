<template>
    <div
        class="min-h-screen bg-[#fbfaf8] text-[#1a1917] font-['Open_Sans',sans-serif] antialiased p-4 sm:p-6 lg:p-8"
    >
        <div class="max-w-3xl mx-auto">
            <!-- Top Action Navigation -->
            <div
                class="flex items-center justify-between mb-8 pb-4 border-b border-[#e4e2dd]"
            >
                <button
                    formType="button"
                    @click="$emit('cancel')"
                    class="inline-flex items-center gap-2 text-sm font-medium text-neutral-600 hover:text-neutral-900 transition-colors"
                >
                    <svg
                        class="w-4 h-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"
                        />
                    </svg>
                    Back to Workspace
                </button>

                <div class="flex items-center gap-3">
                    <!-- Validating / Saving Telemetry indicator -->
                    <span
                        v-if="form.validating"
                        class="text-xs text-neutral-400 flex items-center gap-1.5"
                    >
                        <svg
                            class="animate-spin h-3 w-3 text-neutral-400"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="currentColor"
                                stroke-width="4"
                            ></circle>
                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                            ></path>
                        </svg>
                        Validating...
                    </span>
                    <span
                        v-else-if="lastSavedAt"
                        class="text-xs text-neutral-400"
                    >
                        Draft saved {{ lastSavedAt }}
                    </span>
                </div>
            </div>

            <!-- Header Title -->
            <div class="mb-8">
                <h1
                    class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-900"
                >
                    {{ title }}
                </h1>
                <p class="text-sm text-neutral-500 mt-1">
                    Fill out the details below to create and publish a new job
                    opening.
                </p>
            </div>

            <!-- Main Form -->
            <form @submit.prevent="submitForm" novalidate class="space-y-6">
                <!-- 1. Basic Information -->
                <section
                    class="bg-white border border-[#e4e2dd] rounded-2xl p-6 sm:p-7 shadow-xs"
                >
                    <h2
                        class="text-sm font-bold uppercase tracking-wider text-neutral-800 mb-5 pb-3 border-b border-[#f0eee9]"
                    >
                        1. Basic Information
                    </h2>

                    <div class="space-y-4">
                        <!-- Job Title -->
                        <div>
                            <label
                                for="title"
                                class="block text-xs font-semibold text-neutral-700 mb-1.5"
                            >
                                Job Title <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="title"
                                v-model="form.title"
                                formType="text"
                                :readonly="formType === 'show'"
                                placeholder="e.g. Senior Backend Engineer"
                                required
                                @change="form.validate('title')"
                                @input="handleTitleInput"
                                class="w-full h-11 px-3.5 rounded-xl border bg-white text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none transition-all"
                                :class="[
                                    form.invalid('title')
                                        ? 'border-red-400 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                                        : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                ]"
                            />
                            <p
                                v-if="form.invalid('title')"
                                class="text-xs text-red-500 mt-1.5 flex items-center gap-1"
                            >
                                <svg
                                    class="w-3.5 h-3.5 shrink-0"
                                    fill="currentColor"
                                    viewBox="0 0 20 20"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                                {{ form.errors.title }}
                            </p>

                            <!-- Live Slug Preview -->
                            <p
                                v-if="form.slug"
                                class="text-xs text-neutral-400 mt-1.5 flex items-center gap-1 font-mono"
                            >
                                <span>fullwing.cloud/jobs/{{ form.slug }}</span>
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label
                                    for="employment_type"
                                    class="block text-xs font-semibold text-neutral-700 mb-1.5"
                                >
                                    Employment Type
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <select
                                        :disabled="formType === 'show'"
                                        id="employment_type"
                                        v-model="form.employment_type"
                                        @change="
                                            form.validate('employment_type')
                                        "
                                        class="w-full h-11 px-3.5 pr-8 rounded-xl border bg-white text-sm text-neutral-900 appearance-none focus:outline-none transition-all cursor-pointer"
                                        :class="[
                                            form.invalid('employment_type')
                                                ? 'border-red-400 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                                                : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                        ]"
                                    >
                                        <option value="full_time">
                                            Full-time
                                        </option>
                                        <option value="part_time">
                                            Part-time
                                        </option>
                                        <option value="contract">
                                            Contract
                                        </option>
                                        <option value="internship">
                                            Internship
                                        </option>
                                        <option value="temporary">
                                            Temporary
                                        </option>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-neutral-400"
                                    >
                                        <svg
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 9l-7 7-7-7"
                                            />
                                        </svg>
                                    </div>
                                </div>
                                <p
                                    v-if="form.invalid('employment_type')"
                                    class="text-xs text-red-500 mt-1"
                                >
                                    {{ form.errors.employment_type }}
                                </p>
                            </div>

                            <div>
                                <label
                                    for="workplace_type"
                                    class="block text-xs font-semibold text-neutral-700 mb-1.5"
                                >
                                    Workplace Type
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <select
                                        :disabled="formType === 'show'"
                                        id="workplace_type"
                                        v-model="form.workplace_type"
                                        @change="
                                            form.validate('workplace_type')
                                        "
                                        class="w-full h-11 px-3.5 pr-8 rounded-xl border bg-white text-sm text-neutral-900 appearance-none focus:outline-none transition-all cursor-pointer"
                                        :class="[
                                            form.invalid('workplace_type')
                                                ? 'border-red-400 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                                                : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                        ]"
                                    >
                                        <option value="onsite">Onsite</option>
                                        <option value="remote">Remote</option>
                                        <option value="hybrid">Hybrid</option>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-neutral-400"
                                    >
                                        <svg
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 9l-7 7-7-7"
                                            />
                                        </svg>
                                    </div>
                                </div>
                                <p
                                    v-if="form.invalid('workplace_type')"
                                    class="text-xs text-red-500 mt-1"
                                >
                                    {{ form.errors.workplace_type }}
                                </p>
                            </div>

                            <div>
                                <label
                                    for="experience_level"
                                    class="block text-xs font-semibold text-neutral-700 mb-1.5"
                                >
                                    Experience Level
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <select
                                        :disabled="formType === 'show'"
                                        id="experience_level"
                                        v-model="form.experience_level"
                                        @change="
                                            form.validate('experience_level')
                                        "
                                        class="w-full h-11 px-3.5 pr-8 rounded-xl border bg-white text-sm text-neutral-900 appearance-none focus:outline-none transition-all cursor-pointer"
                                        :class="[
                                            form.invalid('experience_level')
                                                ? 'border-red-400 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                                                : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                        ]"
                                    >
                                        <option value="entry">
                                            Entry Level
                                        </option>
                                        <option value="intermediate">
                                            Mid Level
                                        </option>
                                        <option value="senior">Senior</option>
                                        <option value="lead">Lead</option>
                                        <option value="executive">
                                            Executive
                                        </option>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-neutral-400"
                                    >
                                        <svg
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 9l-7 7-7-7"
                                            />
                                        </svg>
                                    </div>
                                </div>
                                <p
                                    v-if="form.invalid('experience_level')"
                                    class="text-xs text-red-500 mt-1"
                                >
                                    {{ form.errors.experience_level }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <section
                    class="bg-white border border-[#e4e2dd] rounded-2xl p-6 sm:p-7 shadow-xs"
                >
                    <h2
                        class="text-sm font-bold uppercase tracking-wider text-neutral-800 mb-5 pb-3 border-b border-[#f0eee9]"
                    >
                        2. Description & Requirements
                    </h2>

                                <div class="space-y-4">
                        <!-- Salary & Expiration Row -->
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                            <div>
                                <label
                                    for="currency"
                                    class="block text-xs font-semibold text-neutral-700 mb-1.5"
                                >
                                    category
                                </label>
                                <div class="relative">
                                    <select
                                        :disabled="formType === 'show'"
                                        v-model="form.category"
                                        @change="
                                            form.validate('category')
                                        "
                                        class="w-full h-11 px-3.5 pr-8 rounded-xl border border-[#e4e2dd] bg-white text-sm text-neutral-900 appearance-none focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all cursor-pointer"
                                    >
                                        <option v-for="value in category" :value="value" :key="value">{{ value }}</option>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-neutral-400"
                                    >
                                        <svg
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 9l-7 7-7-7"
                                            />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6 mt-5">
                        <div>
                            <label
                                for="description"
                                class="block text-xs font-semibold text-neutral-700 mb-1.5"
                            >
                                Role Summary <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                :readonly="formType === 'show'"
                                id="description"
                                v-model="form.description"
                                rows="4"
                                placeholder="Summarize the core purpose, mission, and day-to-day context for this role..."
                                required
                                @change="form.validate('description')"
                                class="w-full p-3.5 rounded-xl border bg-white text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none transition-all resize-y"
                                :class="[
                                    form.invalid('description')
                                        ? 'border-red-400 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                                        : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                ]"
                            ></textarea>
                            <p
                                v-if="form.invalid('description')"
                                class="text-xs text-red-500 mt-1"
                            >
                                {{ form.errors.description }}
                            </p>
                        </div>

                        <div>
                            <div
                                class="flex items-center justify-between mb-1.5"
                            >
                                <label
                                    class="block text-xs font-semibold text-neutral-700"
                                >
                                    Key Responsibilities
                                </label>
                                <span class="text-xs text-neutral-400">
                                    {{ form.responsibilities.length }} item{{
                                        form.responsibilities.length !== 1
                                            ? "s"
                                            : ""
                                    }}
                                </span>
                            </div>

                            <div
                                v-if="form.responsibilities.length > 0"
                                class="space-y-2 mb-3"
                            >
                                <div
                                    v-for="(
                                        item, index
                                    ) in form.responsibilities"
                                    :key="index"
                                    class="flex items-center justify-between gap-3 p-3 rounded-xl bg-neutral-50 border border-[#e4e2dd] text-sm text-neutral-800"
                                >
                                    <span class="flex-1 leading-snug">{{
                                        item
                                    }}</span>
                                    <button
                                        type="button"
                                        @click="removeResponsibility(index)"
                                        aria-label="Remove item"
                                        class="text-neutral-400 hover:text-neutral-700 transition-colors"
                                    >
                                        <svg
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"
                                            />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <input
                                    :readonly="formType === 'show'"
                                    v-model="newResponsibility"
                                    type="text"
                                    placeholder="Type a responsibility and press Enter..."
                                    @keydown.enter.prevent="addResponsibility"
                                    class="flex-1 h-10 px-3.5 rounded-xl border border-[#e4e2dd] bg-white text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all"
                                />
                                <button
                                    type="button"
                                    @click="addResponsibility"
                                    class="h-10 px-4 rounded-xl border border-[#e4e2dd] bg-neutral-50 hover:bg-neutral-100 text-xs font-semibold text-neutral-800 transition-colors flex items-center gap-1.5"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2.5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 4v16m8-8H4"
                                        />
                                    </svg>
                                    Add
                                </button>
                            </div>
                            <p
                                v-if="form.invalid('responsibilities')"
                                class="text-xs text-red-500 mt-1"
                            >
                                {{ form.errors.responsibilities }}
                            </p>
                        </div>

                        <div>
                            <div
                                class="flex items-center justify-between mb-1.5"
                            >
                                <label
                                    class="block text-xs font-semibold text-neutral-700"
                                >
                                    Candidate Requirements
                                </label>
                                <span class="text-xs text-neutral-400">
                                    {{ form.requirements.length }} item{{
                                        form.requirements.length !== 1
                                            ? "s"
                                            : ""
                                    }}
                                </span>
                            </div>

                            <div
                                v-if="form.requirements.length > 0"
                                class="space-y-2 mb-3"
                            >
                                <div
                                    v-for="(item, index) in form.requirements"
                                    :key="index"
                                    class="flex items-center justify-between gap-3 p-3 rounded-xl bg-neutral-50 border border-[#e4e2dd] text-sm text-neutral-800"
                                >
                                    <span class="flex-1 leading-snug">{{
                                        item
                                    }}</span>
                                    <button
                                        type="button"
                                        @click="removeRequirement(index)"
                                        aria-label="Remove item"
                                        class="text-neutral-400 hover:text-neutral-700 transition-colors"
                                    >
                                        <svg
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"
                                            />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <input
                                    :disabled="formType === 'show'"
                                    v-model="newRequirement"
                                    type="text"
                                    placeholder="Type a requirement and press Enter..."
                                    @keydown.enter.prevent="addRequirement"
                                    class="flex-1 h-10 px-3.5 rounded-xl border border-[#e4e2dd] bg-white text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all"
                                />
                                <button
                                    type="button"
                                    @click="addRequirement"
                                    class="h-10 px-4 rounded-xl border border-[#e4e2dd] bg-neutral-50 hover:bg-neutral-100 text-xs font-semibold text-neutral-800 transition-colors flex items-center gap-1.5"
                                >
                                    <svg
                                        class="w-3.5 h-3.5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2.5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 4v16m8-8H4"
                                        />
                                    </svg>
                                    Add
                                </button>
                            </div>
                            <p
                                v-if="form.invalid('requirements')"
                                class="text-xs text-red-500 mt-1"
                            >
                                {{ form.errors.requirements }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 3. Compensation & Application -->
                <section
                    class="bg-white border border-[#e4e2dd] rounded-2xl p-6 sm:p-7 shadow-xs"
                >
                    <h2
                        class="text-sm font-bold uppercase tracking-wider text-neutral-800 mb-5 pb-3 border-b border-[#f0eee9]"
                    >
                        3. Compensation & Application
                    </h2>

                    <div class="space-y-4">
                
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                            <div>
                                <label
                                    for="currency"
                                    class="block text-xs font-semibold text-neutral-700 mb-1.5"
                                >
                                    Currency
                                </label>
                                <div class="relative">
                                    <select
                                        :disabled="formType === 'show'"
                                        id="currency"
                                        v-model="form.salary_currency"
                                        @change="
                                            form.validate('salary_currency')
                                        "
                                        class="w-full h-11 px-3.5 pr-8 rounded-xl border border-[#e4e2dd] bg-white text-sm text-neutral-900 appearance-none focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all cursor-pointer"
                                    >
                                        <option value="NGN">NGN (₦)</option>
                                        <option value="USD">USD ($)</option>
                                        <option value="EUR">EUR (€)</option>
                                        <option value="GBP">GBP (£)</option>
                                        <option value="GHS">GHS (₵)</option>
                                        <option value="KES">KES (KSh)</option>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-neutral-400"
                                    >
                                        <svg
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 9l-7 7-7-7"
                                            />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label
                                    for="salary_min"
                                    class="block text-xs font-semibold text-neutral-700 mb-1.5"
                                >
                                    Minimum Salary
                                </label>
                                <input
                                    :readonly="formType === 'show'"
                                    id="salary_min"
                                    v-model.number="form.salary_min"
                                    type="number"
                                    placeholder="e.g. 1,200,000"
                                    @change="form.validate('salary_min')"
                                    class="w-full h-11 px-3.5 rounded-xl border bg-white text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none transition-all"
                                    :class="[
                                        form.invalid('salary_min')
                                            ? 'border-red-400 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                                            : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                    ]"
                                />
                                <p
                                    v-if="form.invalid('salary_min')"
                                    class="text-xs text-red-500 mt-1"
                                >
                                    {{ form.errors.salary_min }}
                                </p>
                            </div>

                            <div>
                                <label
                                    for="salary_max"
                                    class="block text-xs font-semibold text-neutral-700 mb-1.5"
                                >
                                    Maximum Salary
                                </label>
                                <input
                                    :readonly="formType === 'show'"
                                    id="salary_max"
                                    v-model.number="form.salary_max"
                                    type="number"
                                    placeholder="e.g. 1,800,000"
                                    @change="form.validate('salary_max')"
                                    class="w-full h-11 px-3.5 rounded-xl border bg-white text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none transition-all"
                                    :class="[
                                        form.invalid('salary_max')
                                            ? 'border-red-400 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                                            : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                    ]"
                                />
                                <p
                                    v-if="form.invalid('salary_max')"
                                    class="text-xs text-red-500 mt-1"
                                >
                                    {{ form.errors.salary_max }}
                                </p>
                            </div>
                        </div>
                    </div>
 
                


                </section>
           
                <div
                    v-if="form.hasErrors"
                    class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 flex items-center gap-2"
                >
                    <svg
                        class="w-4 h-4 shrink-0 text-red-500"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <span
                        >Please review and correct the highlighted fields above
                        before publishing.</span
                    >
                </div>

                <!-- Bottom Actions -->
                <div class="flex items-center justify-between pt-4 pb-12">
                    <button
                        type="button"
                        @click="$emit('cancel')"
                        class="text-sm font-semibold text-neutral-500 hover:text-neutral-900 transition-colors px-2 py-1"
                    >
                        Cancel
                    </button>

                    <div class="flex items-center gap-3">

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="h-11 px-6 rounded-xl bg-neutral-900 hover:bg-black text-white text-sm font-semibold transition-all duration-150 active:scale-[0.99] flex items-center gap-2 shadow-xs disabled:opacity-60 disabled:cursor-not-allowed"
                        >
                            <svg
                                v-if="form.processing"
                                class="animate-spin h-4 w-4 text-white"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <circle
                                    class="opacity-25"
                                    cx="12"
                                    cy="12"
                                    r="10"
                                    stroke="currentColor"
                                    stroke-width="4"
                                ></circle>
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                ></path>
                            </svg>

                            <span>{{
                                form.processing
                                    ? "Publishing..."
                                    : "Publish Job"
                            }}</span>

                            <svg
                                v-if="!form.processing"
                                class="w-4 h-4 text-white"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2.5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import { useForm } from "laravel-precognition-vue";
import { router } from "@inertiajs/vue3";
import PositionController from "@/actions/App/Http/Controllers/PositionController";
import { pushNotiVueNotifications } from "@/composables/pushNotiVueNotifications";

interface Props {
    endpoint?: string;
    initialData?: Record<string, any>;
    method?: "post" | "put" | "patch";
    formType: "store" | "update" | "show";
    userType?: "employer" | "job_seeker";
    title?: string;
    category?: string;
}

const props = withDefaults(defineProps<Props>(), {
    initialData: () => ({}),
    category: () => "",
});

const emit = defineEmits<{
    (e: "success", response: any): void;
    (e: "draft-saved", response: any): void;
    (e: "cancel"): void;
}>();

const formMethod = computed(() => {
    return props.formType === "store" ? "post" : "patch";
});



const formEndpoint: any = computed(() => {
    return props.formType === "store"
        ? PositionController.store.url()
        : PositionController.update.url(props.initialData.id);
});

const category = ref(props.category)

const initialValues = {
    title: (props.initialData.title as string) ?? "",
    slug: (props.initialData.slug as string) ?? "",
    employment_type: (props.initialData.employment_type as string) ?? "",
    workplace_type: (props.initialData.workplace_type as string) ?? "",
    experience_level: (props.initialData.experience_level as string) ?? "",
    description: (props.initialData.description as string) ?? "",
    responsibilities: (props.initialData.responsibilities as string[]) ?? [],
    requirements: (props.initialData.requirements as string[]) ?? [],
    salary_currency: (props.initialData.salary_currency as string) ?? "",
    salary_min: (props.initialData.salary_min as number) ?? 0,
    salary_max: (props.initialData.salary_max as number) ?? 0,
    category: category.value, 
};

const form = useForm(formMethod.value, formEndpoint.value, {
    ...initialValues,
});

console.log(props.category);

const newResponsibility = ref("");
const newRequirement = ref("");
const lastSavedAt = ref<string | null>(null);
let slugDebounceTimeout: ReturnType<typeof setTimeout> | null = null;

const deriveSlug = (text: string) => {
    return text
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, "")
        .replace(/[\s_-]+/g, "-")
        .replace(/^-+|-+$/g, "");
};

const handleTitleInput = () => {
    form.slug = deriveSlug(form.title);

    if (slugDebounceTimeout) clearTimeout(slugDebounceTimeout);

    slugDebounceTimeout = setTimeout(() => {
        form.validate("title");
        form.validate("slug");
    }, 400);
};

// Dynamic List Operations
const addResponsibility = () => {
    if (props.formType === "show") {
        return;
    }
    const trimmed = newResponsibility.value.trim();

    if (trimmed) {
        form.responsibilities.push(trimmed);
        newResponsibility.value = "";
        form.validate("responsibilities");
    }
};

const removeResponsibility = (index: number) => {
    if (props.formType === "show") {
        return;
    }
    form.responsibilities.splice(index, 1);
    form.validate("responsibilities");
};

const addRequirement = () => {
    if (props.formType === "show") {
        return;
    }
    const trimmed = newRequirement.value.trim();

    if (trimmed) {
        form.requirements.push(trimmed);
        newRequirement.value = "";
        form.validate("requirements");
    }
};

const removeRequirement = (index: number) => {
    if (props.formType === "show") {
        return;
    }
    form.requirements.splice(index, 1);
    form.validate("requirements");
};

const submitForm = () => {
    if (props.formType === "show") {
        return;
    }

    form.submit({
        onValidationError(response) {
        
        },
    }).then((response: any) => {
        pushNotiVueNotifications(response.data , 'notification')
        router.get(PositionController.index.url());
    });
};
</script>

<style scoped>
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}
</style>
