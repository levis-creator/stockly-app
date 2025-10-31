<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DocumentationController extends Controller
{
    public function index()
    {
        return redirect()->route('docs.show', ['version' => '1.0', 'page' => 'introduction']);
    }
    
    public function show($version, $page = 'introduction')
    {
        $docsPath = resource_path("docs/{$version}");
        
        if (!is_dir($docsPath)) {
            abort(404, 'Documentation version not found');
        }
        
        $filePath = "{$docsPath}/{$page}.md";
        
        if (!file_exists($filePath)) {
            abort(404, 'Documentation page not found');
        }
        
        $content = file_get_contents($filePath);
        
        // Simple markdown parsing (basic)
        $html = $this->parseMarkdown($content);
        
        return view('documentation.show', [
            'content' => $html,
            'version' => $version,
            'page' => $page,
            'title' => $this->getPageTitle($content)
        ]);
    }
    
    private function parseMarkdown($content)
    {
        // Basic markdown parsing
        $html = htmlspecialchars($content);
        
        // Headers
        $html = preg_replace('/^# (.*$)/m', '<h1>$1</h1>', $html);
        $html = preg_replace('/^## (.*$)/m', '<h2>$1</h2>', $html);
        $html = preg_replace('/^### (.*$)/m', '<h3>$1</h3>', $html);
        
        // Bold
        $html = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $html);
        
        // Italic
        $html = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $html);
        
        // Lists
        $html = preg_replace('/^- (.*$)/m', '<li>$1</li>', $html);
        $html = preg_replace('/(<li>.*<\/li>)/s', '<ul>$1</ul>', $html);
        
        // Paragraphs
        $html = preg_replace('/\n\n/', '</p><p>', $html);
        $html = '<p>' . $html . '</p>';
        
        // Clean up empty paragraphs
        $html = preg_replace('/<p><\/p>/', '', $html);
        
        return $html;
    }
    
    private function getPageTitle($content)
    {
        if (preg_match('/^# (.*$)/m', $content, $matches)) {
            return $matches[1];
        }
        return 'Documentation';
    }
}
