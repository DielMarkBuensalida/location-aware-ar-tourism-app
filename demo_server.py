#!/usr/bin/env python3
"""
Heritage AR Trail - Python Demo Server
Serves HTML files and provides mock API endpoints
"""

from http.server import HTTPServer, SimpleHTTPRequestHandler
import json
import os
import sys
from pathlib import Path
from urllib.parse import urlparse, parse_qs

class HeritageARHandler(SimpleHTTPRequestHandler):
    """Custom HTTP handler for Heritage AR Trail"""
    
    # Sample heritage sites data
    SITES = [
        {
            "id": 1,
            "name": "Welcome to Heritage AR",
            "latitude": 40.7128,
            "longitude": -74.0060,
            "description": "This is a sample heritage site. Use the admin panel to add real historical locations.",
            "object_url": None
        }
    ]
    
    # Sample categories
    CATEGORIES = [
        {"id": 1, "name": "Historical Monuments", "icon": "bi-bank", "color": "#8B4513"},
        {"id": 2, "name": "Cultural Sites", "icon": "bi-palette", "color": "#9370DB"},
        {"id": 3, "name": "Natural Heritage", "icon": "bi-tree", "color": "#228B22"},
        {"id": 4, "name": "Religious Sites", "icon": "bi-moon-stars", "color": "#DAA520"},
        {"id": 5, "name": "Archaeological Sites", "icon": "bi-search", "color": "#CD853F"},
        {"id": 6, "name": "Modern Heritage", "icon": "bi-building", "color": "#708090"}
    ]
    
    def do_GET(self):
        """Handle GET requests"""
        parsed_path = urlparse(self.path)
        path = parsed_path.path
        query = parse_qs(parsed_path.query)
        
        # API: Get sites
        if path == '/get_sites.php' or path == '/api/sites':
            return self.serve_json(self.SITES)
        
        # API: Get categories
        elif path == '/api/categories':
            return self.serve_json(self.CATEGORIES)
        
        # API: Get site by ID
        elif path.startswith('/api/sites/'):
            try:
                site_id = int(path.split('/')[-1])
                site = next((s for s in self.SITES if s['id'] == site_id), None)
                if site:
                    return self.serve_json(site)
                else:
                    return self.serve_json({"error": "Site not found"}, 404)
            except (ValueError, IndexError):
                return self.serve_json({"error": "Invalid ID"}, 400)
        
        # API: Status/Health check
        elif path == '/api/status' or path == '/api/health':
            return self.serve_json({
                "status": "online",
                "database": "mock",
                "version": "1.0.0",
                "timestamp": "2026-04-15T11:00:00Z"
            })
        
        # Serve HTML files
        else:
            # Serve index for root
            if path == '/' or path == '':
                path = '/index.php'
            
            file_path = Path('.') / path.lstrip('/')
            
            # Handle PHP files as HTML
            if str(file_path).endswith('.php'):
                html_path = str(file_path).replace('.php', '.html')
                if Path(html_path).exists():
                    file_path = Path(html_path)
                else:
                    # Return PHP info page
                    return self.serve_html(self.get_php_info_page(path))
            
            # Serve static files
            if file_path.exists() and file_path.is_file():
                self.serve_file(file_path)
            else:
                return self.serve_html(self.get_404_page(), 404)
    
    def serve_json(self, data, status=200):
        """Serve JSON response"""
        try:
            response = json.dumps(data, indent=2)
            self.send_response(status)
            self.send_header('Content-Type', 'application/json')
            self.send_header('Access-Control-Allow-Origin', '*')
            self.send_header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
            self.send_header('Access-Control-Allow-Headers', 'Content-Type')
            self.send_header('Content-Length', str(len(response)))
            self.end_headers()
            self.wfile.write(response.encode())
            return True
        except Exception as e:
            print(f"Error serving JSON: {e}")
            return False
    
    def serve_html(self, content, status=200):
        """Serve HTML response"""
        try:
            self.send_response(status)
            self.send_header('Content-Type', 'text/html')
            self.send_header('Content-Length', str(len(content)))
            self.end_headers()
            self.wfile.write(content.encode())
            return True
        except Exception as e:
            print(f"Error serving HTML: {e}")
            return False
    
    def serve_file(self, file_path):
        """Serve a static file"""
        try:
            with open(file_path, 'rb') as f:
                content = f.read()
            
            # Determine content type
            if str(file_path).endswith('.css'):
                content_type = 'text/css'
            elif str(file_path).endswith('.js'):
                content_type = 'application/javascript'
            elif str(file_path).endswith('.json'):
                content_type = 'application/json'
            elif str(file_path).endswith('.html'):
                content_type = 'text/html'
            elif str(file_path).endswith('.png'):
                content_type = 'image/png'
            elif str(file_path).endswith('.jpg'):
                content_type = 'image/jpeg'
            else:
                content_type = 'application/octet-stream'
            
            self.send_response(200)
            self.send_header('Content-Type', content_type)
            self.send_header('Content-Length', str(len(content)))
            self.end_headers()
            self.wfile.write(content)
        except Exception as e:
            print(f"Error serving file {file_path}: {e}")
            self.serve_html(self.get_404_page(), 404)
    
    def get_php_info_page(self, php_file):
        """Generate info page for PHP files"""
        return f"""<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heritage AR Trail - Demo Server</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {{ background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; color: #333; }}
        .container {{ margin-top: 3rem; }}
        .card {{ border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }}
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-body p-5">
                <h1 class="card-title mb-4">🏛️ Heritage AR Trail - Demo Server</h1>
                <div class="alert alert-info">
                    <strong>Running in Demo Mode</strong><br>
                    Docker is unavailable. Running with mock data and static files.
                </div>
                
                <h2>📍 Available Endpoints</h2>
                <ul>
                    <li><a href="/">/</a> - Landing page</li>
                    <li><a href="/map.php">/map.php</a> - Map view</li>
                    <li><a href="/ar.php">/ar.php</a> - AR experience</li>
                    <li><a href="/get_sites.php">/get_sites.php</a> - API: Get all sites (JSON)</li>
                    <li><a href="/api/categories">/api/categories</a> - API: Get categories (JSON)</li>
                    <li><a href="/api/status">/api/status</a> - API: Health check (JSON)</li>
                </ul>
                
                <h2>📊 Sample Data</h2>
                <div class="alert alert-secondary">
                    <strong>Heritage Sites:</strong> 1 sample site<br>
                    <strong>Categories:</strong> 6 default categories<br>
                    <strong>Database:</strong> Mock (not connected to MySQL)
                </div>
                
                <h2>🎯 Next Steps</h2>
                <ol>
                    <li>Visit <a href="/">Landing Page</a></li>
                    <li>Check out <a href="/map.php">Map View</a></li>
                    <li>Try <a href="/ar.php">AR Experience</a></li>
                    <li>Test <a href="/get_sites.php">API Endpoint</a></li>
                </ol>
                
                <hr>
                <p class="text-muted"><small>To run with full database functionality, use: <code>docker-compose up --build</code></small></p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>"""
    
    def get_404_page(self):
        """Generate 404 page"""
        return """<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Not Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .center { display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
    </style>
</head>
<body>
    <div class="center">
        <div class="card p-5 text-center">
            <h1 class="display-1">404</h1>
            <p class="lead">Page not found</p>
            <a href="/" class="btn btn-primary">Back to Home</a>
        </div>
    </div>
</body>
</html>"""
    
    def log_message(self, format, *args):
        """Override log message to show path"""
        print(f"[{self.client_address[0]}] {format % args}")


def run_server(port=8080):
    """Start the demo server"""
    server_address = ('', port)
    httpd = HTTPServer(server_address, HeritageARHandler)
    
    print(f"""
    ╔════════════════════════════════════════════════════════╗
    ║  🏛️  Heritage AR Trail - Demo Server                   ║
    ║                                                        ║
    ║  Server running at: http://localhost:{port}            ║
    ║                                                        ║
    ║  📍 Routes:                                            ║
    ║    / - Landing page                                   ║
    ║    /get_sites.php - API (Sites)                       ║
    ║    /api/categories - API (Categories)                 ║
    ║    /api/status - Health check                         ║
    ║                                                        ║
    ║  To stop: Press Ctrl+C                                ║
    ╚════════════════════════════════════════════════════════╝
    """)
    
    try:
        httpd.serve_forever()
    except KeyboardInterrupt:
        print("\n✅ Server stopped")
        httpd.server_close()


if __name__ == '__main__':
    port = int(sys.argv[1]) if len(sys.argv) > 1 else 8080
    run_server(port)
