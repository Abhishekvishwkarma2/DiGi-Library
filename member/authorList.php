<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Books by Author Alphabet</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
  <div class="container my-5">
    <h3 class="text-center mb-4">Browse Books by Author Initial</h3>
    <div class="d-flex flex-wrap justify-content-center mb-4">
      <!-- Generate A-Z buttons -->
      <script>
        document.write(
          Array.from({length: 26}, (_, i) => 
            `<a href="search_books.php?name='${String.fromCharCode(65 + i)}'" class="btn btn-primary m-1 letter-btn" data-letter="${String.fromCharCode(65 + i)}">${String.fromCharCode(65 + i)}</a>`
          ).join('')
        );
      </script>
    </div>

    <div id="booksContainer" class="row">
      <!-- Books will be loaded here -->
    </div>
  </div>

  <script>
    document.querySelectorAll('.letter-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        const letter = this.getAttribute('data-letter');
        
        fetch(`get_books.php?letter=${letter}`)
          .then(res => res.json())
          .then(data => {
            const container = document.getElementById('booksContainer');
            container.innerHTML = '';

            if (data.length === 0) {
              container.innerHTML = '<p class="text-center">No books found.</p>';
              return;
            }

            data.forEach(book => {
              container.innerHTML += `
                <div class="col-md-4 mb-3">
                  <div class="card shadow">
                    <div class="card-body">
                      <h5 class="card-title">${book.title}</h5>
                      <p class="card-text"><strong>Author:</strong> ${book.author}</p>
                    </div>
                  </div>
                </div>
              `;
            });
          });
      });
    });
  </script>
</body>
</html>
