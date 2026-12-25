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
                'image'=>"",
                'name' => "General Medicine",
                'description' => "Fever, Body Pain & General Health"
            ]
        ];



        return view('website/home')->with($this->data);
    }
}
