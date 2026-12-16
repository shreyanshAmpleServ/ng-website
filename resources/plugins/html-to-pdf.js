import html2pdf from 'html2pdf.js';

// Expose it globally
window.downloadPDF = function(filename = '', target = null) {
    const element = document.getElementById(`${target || 'pdf-content'}`);

    const opt = {
      margin:       0.5,
      filename:     `${filename}.pdf`,
      image:        { type: 'jpg', quality: 1 },
      html2canvas:  { scale: 2, useCORS: true, allowTaint: false  },
      jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
    };
  
    html2pdf().set(opt).from(element).save();
}