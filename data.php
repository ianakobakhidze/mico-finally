<?php

$header = [
    "contacts" => [
        [
            "link" => "#",
            "icon" => "fa fa-phone",
            "text" => "Call : +01 123455678990"
        ],
        [
            "link" => "#",
            "icon" => "fa fa-envelope",
            "text" => "Email : demo@gmail.com"
        ],
        [
            "link" => "#",
            "icon" => "fa fa-map-marker",
            "text" => "Location"
        ]
    ],

    "logo" => "images/logo.png",

    "menu" => [
        [
            "title" => "Home",
            "link" => "index.php"
        ],
        [
            "title" => "About",
            "link" => "about.php"
        ],
        [
            "title" => "Treatment",
            "link" => "treatment.php"
        ],
        [
            "title" => "Doctors",
            "link" => "doctor.php"
        ],
        [
            "title" => "Testimonial",
            "link" => "testimonial.php"
        ],
        [
            "title" => "Contact Us",
            "link" => "contact.php"
        ]
    ],

    "auth" => [
        [
            "title" => "Login",
            "icon" => "fa fa-user"
        ],
        [
            "title" => "Sign Up",
            "icon" => "fa fa-user"
        ]
    ]

];


$about = [
  "image" => "images/about-img.jpg",
  "title" => "About",
  "highlight" => "Hospital",
  "text" => "has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors...",
  "button_text" => "Read More",
  "button_link" => "#"
];




$info = [

  "logo" => "images/logo.png",
  "logo_link" => "#",

  "subscribe" => [
    "placeholder" => "Your email",
    "button" => "Subscribe",
    "action" => "#"
  ],

  "address" => [
    "title" => "Address",

    "contact" => [
      [
        "icon" => "fa fa-map-marker",
        "text" => "Location",
        "link" => "#"
      ],
      [
        "icon" => "fa fa-phone",
        "text" => "Call +01 1234567890",
        "link" => "#"
      ],
      [
        "icon" => "fa fa-envelope",
        "text" => "demo@gmail.com",
        "link" => "#"
      ]
    ],

    "social" => [
      ["icon" => "fa fa-facebook", "link" => "#"],
      ["icon" => "fa fa-twitter", "link" => "#"],
      ["icon" => "fa fa-linkedin", "link" => "#"],
      ["icon" => "fa fa-instagram", "link" => "#"]
    ]
  ],

  "links" => [
    "title" => "Useful link",
    "items" => [
      ["text" => "Home", "link" => "index.php", "active" => ""],
      ["text" => "About", "link" => "about.php", "active" => "active"],
      ["text" => "Treatment", "link" => "treatment.php", "active" => ""],
      ["text" => "Doctors", "link" => "doctor.php", "active" => ""],
      ["text" => "Testimonial", "link" => "testimonial.php", "active" => ""],
      ["text" => "Contact us", "link" => "contact.php", "active" => ""]
    ]
  ],

  "posts" => [
    "title" => "LATEST POSTS",
    "items" => [
      [
        "img" => "images/post1.jpg",
        "text" => "Normal distribution"
      ],
      [
        "img" => "images/post2.jpg",
        "text" => "Normal distribution"
      ]
    ]
  ],

  "news" => [
    "title" => "News",
    "items" => [
      [
        "img" => "images/post3.jpg",
        "text" => "Normal distribution"
      ],
      [
        "img" => "images/post4.png",
        "text" => "Normal distribution"
      ]
    ]
  ]

];

$footer = [
  "text" => "All Rights Reserved By",
  "link" => "https://html.design/",
  "link_text" => "Free Html Templates"
];

$contactTitle = "Get In Touch";

$contactForm = [
    [
        "type" => "text",
        "placeholder" => "Full Name"
    ],
    [
        "type" => "email",
        "placeholder" => "Email"
    ],
    [
        "type" => "text",
        "placeholder" => "Phone Number"
    ],
    [
        "type" => "text",
        "placeholder" => "Message",
        "class" => "message-box"
    ]
];

$contactButton = "SEND";
$contactImage = "images/contact-img.jpg";




$sliderData = [
    "dot_image" => "images/dots.png",
    "prev_image" => "images/prev.png",
    "next_image" => "images/next.png",
    "slides" => [
        [
            "title" => "Mico",
            "subtitle" => "Hospital",
            "text" => "when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to",
            "link" => "",
            "link_text" => "Contact Us",
            "image" => "images/slider-img.jpg"
        ],
        [
            "title" => "Mico",
            "subtitle" => "Hospital",
            "text" => "when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to",
            "link" => "",
            "link_text" => "Contact Us",
            "image" => "images/slider-img.jpg"
        ],
        [
            "title" => "Mico",
            "subtitle" => "Hospital",
            "text" => "when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to",
            "link" => "",
            "link_text" => "Contact Us",
            "image" => "images/slider-img.jpg"
        ]
    ]
];

$bookSection = [
    'title' => 'BOOK',
    'highlight' => 'APPOINTMENT',

    'fields_row1' => [
        [
            'label' => 'Patient Name',
            'type' => 'text',
            'id' => 'inputPatientName',
            'placeholder' => ''
        ],
        [
            'label' => "Doctor's Name",
            'type' => 'select',
            'id' => 'inputDoctorName',
            'options' => ['Normal distribution', 'Normal distribution', 'Normal distribution']
        ],
        [
            'label' => "Department's Name",
            'type' => 'select',
            'id' => 'inputDepartmentName',
            'options' => ['Normal distribution', 'Normal distribution', 'Normal distribution']
        ]
    ],

    'fields_row2' => [
        [
            'label' => 'Phone Number',
            'type' => 'number',
            'id' => 'inputPhone',
            'placeholder' => 'XXXXXXXXXX'
        ],
        [
            'label' => 'Symptoms',
            'type' => 'text',
            'id' => 'inputSymptoms',
            'placeholder' => ''
        ],
        [
            'label' => 'Choose Date',
            'type' => 'text',
            'id' => 'inputDate'
            
        ]
    ],

    'button' => 'Submit Now'
];



$clientSection = [
    'title' => 'Testimonial',
    'carousel_id' => 'customCarousel2',

    'testimonials' => [
        [
            'name' => 'Morijorch',
            'subtitle' => 'Default model text',
            'text' => "editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Variouseditors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Variouseditors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various"
        ],
        [
            'name' => 'Rochak',
            'subtitle' => 'Default model text',
            'text' => "Variouseditors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Variouseditors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy."
        ],
        [
            'name' => 'Brad Johns',
            'subtitle' => 'Default model text',
            'text' => "Variouseditors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy, editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Variouseditors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various"
        ]
    ]
];



$teamSection = [
    'title' => 'Our',
    'highlight' => 'Doctors',

    'members' => [
        [
            'image' => 'images/team1.jpg',
            'name' => 'Hennry',
            'degree' => 'MBBS',
            'socials' => [
                ['icon' => 'fa fa-facebook', 'link' => '#'],
                ['icon' => 'fa fa-twitter', 'link' => '#'],
                ['icon' => 'fa fa-linkedin', 'link' => '#'],
                ['icon' => 'fa fa-instagram', 'link' => '#']
            ]
        ],
        [
            'image' => 'images/team2.jpg',
            'name' => 'Jenni',
            'degree' => 'MBBS',
            'socials' => [
                ['icon' => 'fa fa-facebook', 'link' => '#'],
                ['icon' => 'fa fa-twitter', 'link' => '#'],
                ['icon' => 'fa fa-linkedin', 'link' => '#'],
                ['icon' => 'fa fa-instagram', 'link' => '#']
            ]
        ],
        [
            'image' => 'images/team3.jpg',
            'name' => 'Morco',
            'degree' => 'MBBS',
            'socials' => [
                ['icon' => 'fa fa-facebook', 'link' => '#'],
                ['icon' => 'fa fa-twitter', 'link' => '#'],
                ['icon' => 'fa fa-linkedin', 'link' => '#'],
                ['icon' => 'fa fa-instagram', 'link' => '#']
            ]
        ]
    ]
];



$treatmentSection = [
    'side_image' => 'images/treatment-side-img.jpg',
    'title' => 'Hospital',
    'highlight' => 'Treatment',

    'cards' => [
        [
            'image' => 'images/t1.png',
            'title' => 'Nephrologist Care',
            'text' => "alteration in some form, by injected humour, or randomised words which don't look even slightly e sure there isn't anything",
            'link' => '',
            'link_text' => 'Read More'
        ],
        [
            'image' => 'images/t2.png',
            'title' => 'Eye Care',
            'text' => "alteration in some form, by injected humour, or randomised words which don't look even slightly e sure there isn't anything",
            'link' => '',
            'link_text' => 'Read More'
        ],
        [
            'image' => 'images/t3.png',
            'title' => 'Pediatrician Clinic',
            'text' => "alteration in some form, by injected humour, or randomised words which don't look even slightly e sure there isn't anything",
            'link' => '',
            'link_text' => 'Read More'
        ],
        [
            'image' => 'images/t4.png',
            'title' => 'Parental Care',
            'text' => "alteration in some form, by injected humour, or randomised words which don't look even slightly e sure there isn't anything",
            'link' => '',
            'link_text' => 'Read More'
        ]
    ]
];


$teamSection = [
    'title' => 'Our',
    'highlight' => 'Doctors',

    'members' => [
        [
            'image' => 'images/team1.jpg',
            'name' => 'Hennry',
            'position' => 'MBBS'
        ],
        [
            'image' => 'images/team2.jpg',
            'name' => 'Jenni',
            'position' => 'MBBS'
        ],
        [
            'image' => 'images/team3.jpg',
            'name' => 'Morco',
            'position' => 'MBBS'
        ]
    ]
];









?>
