function downloadCV() {
    const element = document.getElementById('cvContent');
    const name = document.querySelector('.cv-name')?.textContent || 'resume';
    
    const printWindow = window.open('', '', 'width=800,height=600');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>${name}</title>
            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    color: #333;
                    line-height: 1.6;
                    padding: 20px;
                }
                .cv-output {
                    max-width: 800px;
                    margin: 0 auto;
                }
                .cv-header {
                    display: flex;
                    align-items: center;
                    gap: 30px;
                    margin-bottom: 40px;
                    padding-bottom: 30px;
                    border-bottom: 3px solid #667eea;
                    text-align: left;
                }
                .cv-photo {
                    width: 120px;
                    height: 120px;
                    border-radius: 10px;
                    object-fit: cover;
                    border: 3px solid #667eea;
                }
                .cv-name {
                    font-size: 28px;
                    font-weight: 700;
                    margin-bottom: 5px;
                }
                .cv-title {
                    font-size: 16px;
                    color: #667eea;
                    font-weight: 600;
                    margin-bottom: 10px;
                }
                .cv-contact {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 15px;
                    font-size: 12px;
                    color: #666;
                }
                .cv-section {
                    margin-bottom: 25px;
                }
                .cv-section h2 {
                    font-size: 14px;
                    font-weight: 700;
                    text-transform: uppercase;
                    margin-bottom: 10px;
                    padding-bottom: 6px;
                    border-bottom: 2px solid #667eea;
                }
                .cv-content, .cv-section p {
                    font-size: 12px;
                    color: #666;
                    white-space: pre-wrap;
                    word-break: break-word;
                }
                .skills-list {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 8px;
                }
                .skill-tag {
                    background: #f9f9f9;
                    color: #667eea;
                    padding: 4px 10px;
                    border-radius: 15px;
                    font-size: 11px;
                    border: 1px solid #667eea;
                }
                @media print {
                    body { padding: 0; }
                }
            </style>
        </head>
        <body>
            ${element.innerHTML}
        </body>
        </html>
    `);
    printWindow.document.close();
    
    setTimeout(() => {
        printWindow.print();
    }, 250);
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.cv-form');
    
    if (form) {
        const inputs = form.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
            });
        });

        const fileInput = document.getElementById('profile_image');
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        console.log('Image selected: ' + e.target.files[0].name);
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }
    }
});

window.addEventListener('beforeprint', function() {
});