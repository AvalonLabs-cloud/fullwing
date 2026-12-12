<?php

namespace App;

enum Role: string
{
    case JobSeeker = 'job_seeker';
    case Employer = 'employer';
}
