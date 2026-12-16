<!-- All company deatils -->
@php $companyDetails = getGlobalEntity('company_', $searchInSubstring = true); @endphp

<script type="application/ld+json">
    {
    "@context": "https://schema.org",
    "@type": "ContactPage",
        "mainEntity": {
            "@type": "Organization",
            "name": "{{ ! empty($companyDetails['company_name']) ? ($companyDetails['company_phone']['value'] ?? '') : ''}}",
            "url": "{{ route('home') }}",
            "logo": "{{ ! empty($companyDetails['company_logo']) ? (
                ! empty($companyDetails['company_logo']['singleMedia']) 
                        ? (env('API_BASE_URL') . $companyDetails['company_logo']['singleMedia']['url'])
                        : asset('images/logo.png')
                ) : asset('images/logo.png') }}",
            
            "description": "{{ ! empty($companyDetails['company_short_description']) ? (markdownToHTML($companyDetails['company_short_description'])) : ''}}"
            "contactPoint": {
                "@type": "ContactPoint",
                "telephone": "{{ ! empty($companyDetails['company_phone']) ? ($companyDetails['company_phone']['value'] ?? '') : ''}}",
                "contactType": "customer service",
                "email": "{{ ! empty($companyDetails['company_email']) ? ($companyDetails['company_email']['value'] ?? '') : ''}}",
            },
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "{{ ! empty($companyDetails['company_address']) ? (markdownToHTML($companyDetails['company_address'])) : ''}}",
                "addressLocality": "{{ ! empty($companyDetails['company_address_locality']) ? (markdownToHTML($companyDetails['company_address_locality'])) : ''}}",
                "addressRegion": "{{ ! empty($companyDetails['company_region_code']) ? (markdownToHTML($companyDetails['company_region_code'])) : ''}}",
                "postalCode": "{{ ! empty($companyDetails['company_postal_code']) ? (markdownToHTML($companyDetails['company_postal_code'])) : ''}}",
                "addressCountry": "{{ ! empty($companyDetails['company_country']) ? (markdownToHTML($companyDetails['company_country'])) : ''}}"
            }
        }
    }
</script>