<?php

namespace App;

enum RegistrationPhase: string
{
    case PhoneNumber = 'phone_number';
    case RoleSelection = 'role_selection';
    case JobSeekerProfileInfo = 'job_seeker_profile_info';
    case EmployerProfileInfo = 'employer_profile_info';
}
