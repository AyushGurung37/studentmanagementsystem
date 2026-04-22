     // Set active nav link
    document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        });
       
    document.getElementById('adminLoginBtn').addEventListener('click', function(e) {
        e.preventDefault();
        
        this.innerHTML = 'Redirecting...';
        this.disabled = true;

        console.log('Redirecting to Admin login page...');
        
        // Add this line to actually redirect:
        setTimeout(() => {
            window.location.href = 'adminlogin.html';
        }, 1500);
    });

    document.getElementById('studentLoginBtn').addEventListener('click', function(e) {
            e.preventDefault();
            
        this.innerHTML = 'Redirecting...';
        this.disabled = true;

        console.log('Redirecting to Student login page...');
        
        // Add this line to actually redirect:
        setTimeout(() => {
            window.location.href = 'studentlogin.html';
        }, 1500);     
    }); 