@props([
    'faqs' => []
])

@php
    $mainEntity = [];

    foreach($faqs as $faq) {
        $mainEntity[] = [
            "@type"=> "Question",
            "name"=> $faq['name'],
            "acceptedAnswer" => [       
                "@type" => "Answer",
                "text" => strip_tags($faq['description'])
            ]
        ];
    }
@endphp

<script type="application/ld+json">
    {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": @json($mainEntity)
    }
</script>
