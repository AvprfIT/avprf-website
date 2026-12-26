<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function index(Request $request)
    {

        $this->data = array();

        $this->data['faqs'] = [
            [
                'question' => 'How can I book an appointment at AVPRF?',
                'answer' => 'You can book an appointment by contacting our clinic or visiting AVPRF directly.'
            ],
            [
                'question' => 'What Ayurvedic treatments are available at AVPRF?',
                'answer' => 'We offer various Ayurvedic treatments and specialised therapies based on individual health needs.'
            ],
            [
                'question' => 'Which health conditions can be treated at AVPRF?',
                'answer' => 'Our physicians provide consultations and treatment for various health conditions based on Ayurvedic principles.'
            ],
            [
                'question' => 'Does AVPRF offer Panchakarma treatments?',
                'answer' => 'Yes, AVPRF offers specialised Panchakarma therapies under the guidance of experienced Ayurvedic physicians.'
            ],
            [
                'question' => 'Are personalised treatment plans available?',
                'answer' => 'Yes, treatment plans are designed according to individual health conditions and physician assessments.'
            ],
            [
                'question' => 'Does AVPRF welcome international patients?',
                'answer' => 'Yes, we welcome international patients seeking Ayurvedic consultations and treatments.'
            ],
            [
                'question' => 'What educational courses are offered at AVPRF?',
                'answer' => 'AVPRF offers various Ayurveda educational and clinical training programmes for Indian and international students.'
            ],
            [
                'question' => 'How is AVPRF involved in Ayurvedic research?',
                'answer' => 'AVPRF actively engages in Ayurvedic research and collaborative scientific studies.'
            ],
        ];

        $this->data['our_specialities'] = [
            [
                'image' => "/images/departments/AVPRF_General_Medicine.webp",
                'name' => "General Medicine",
                'description' => "Fever, Body Pain & General Health"
            ],
            [
                'image' => "/images/departments/Anorectal_&_Proctology_Clinic.webp",
                'name' => "Anorectal & Proctology",
                'description' => "Piles, Fissure & Fistula Care"
            ],
            [
                'image' => "/images/departments/AVPRF_Dermatology_Clinic.webp",
                'name' => "Dermatology",
                'description' => "Skin Problems, Acne & Psoriasis"
            ],
            [
                'image' => "/images/departments/AVPRF_Ophthalmology_Eye_Clinic.webp",
                'name' => "Ophthalmology / Eye",
                'description' => "Eye Pain, Dry Eyes & Vision Care"
            ],
            [
                'image' => "/images/departments/AVPRF_Gastroenterology_Clinic.webp",
                'name' => "Gastroenterology",
                'description' => "Stomach Pain, Acidity & Digestive"
            ],
            [
                'image' => "/images/departments/AVPRF_Urology_&_Nephrology_Clinic.webp",
                'name' => "Urology",
                'description' => "Urine, Kidney & Bladder Problems"
            ],
            [
                'image' => "/images/departments/AVPRF_Endocrinology_&_Metabolic_Medicine_Clinic.webp",
                'name' => "Endocrinology and Diabetology",
                'description' => "Diabetes, Thyroid & Hormonal"
            ],
            [
                'image' => "/images/departments/AVPRF_Neurology_Clinic.webp",
                'name' => "Neurology",
                'description' => "Headache, Migraine & Nerve Care"
            ],
            [
                'image' => "/images/departments/AVPRF_ENT_Otolaryngology_Clinic.webp",
                'name' => "ENT / Otolaryngology",
                'description' => "Ear, Nose & Throat Care"
            ],
            [
                'image' => "/images/departments/AVPRF_Rheumatology_&_Musculoskeletal_Medicine_Clinic.webp",
                'name' => "Rheumatology & Musculoskeletal",
                'description' => "Joint Pain, Arthritis & Muscle Pain"
            ],
            [
                'image' => "/images/departments/AVPRF_Obstetrics_&_Gynaecology_Clinic.webp",
                'name' => "Sexual & Reproductive",
                'description' => "Sexual Health, Infertility & Reproductive Care"
            ],
            [
                'image' => "/images/departments/AVPRF_Sexual_&_Reproductive_Health_Clinic.webp",
                'name' => "Obstetrics & Gynaecology",
                'description' => "Period Problems, PCOS & Women’s Health"
            ],
        ];

        $this->data['our_doctors'] = [
            [
                'image' => "/images/doctors/drsomitkumar.webp",
                'name' => "Dr. Somit Kumar",
                'description' => "BAMS, MD (Ayu), Phd"
            ],
            [
                'image' => "/images/doctors/drsrinivasan.webp",
                'name' => "Dr. Srinivasan",
                'description' => "BAMS, MD (Ayu), Phd"
            ],
            [
                'image' => "/images/doctors/drragavendara.webp",
                'name' => "Dr. Ragavendara",
                'description' => "BAMS, MD (Ayu), Phd"
            ],
            [
                'image' => "/images/doctors/drpremsankar.webp",
                'name' => "Dr. Pramsankar",
                'description' => "BAMS, MD (Ayu), Phd"
            ],
            [
                'image' => "/images/doctors/druma.webp",
                'name' => "Dr. Uma",
                'description' => "BAMS, MD (Ayu), Phd"
            ],
            [
                'image' => "/images/doctors/druthiraleka.webp",
                'name' => "Dr. Uthiraleka",
                'description' => "BAMS, MD (Ayu), Phd"
            ],
            [
                'image' => "/images/doctors/druthiraleka.webp",
                'name' => "Dr. Pooja",
                'description' => "BAMS, MD (Ayu), Phd"
            ],
             [
                'image' => "/images/doctors/drpooja.webp",
                'name' => "Dr. Pooja",
                'description' => "BAMS, MD (Ayu), Phd"
            ],
        ];



        return view('website/home')->with($this->data);
    }
}
