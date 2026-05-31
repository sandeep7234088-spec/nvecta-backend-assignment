<?php

namespace App\Controllers;

use App\Models\NoteModel;
use CodeIgniter\API\ResponseTrait;

class NotesController extends BaseController
{
    use ResponseTrait;

    protected $noteModel;

    public function __construct()
    {
        $this->noteModel = new NoteModel();
    }

    public function notes_view()
    {
        return view('notes_view');
    }

    public function index()
    {
        $limit = $this->request->getVar('limit') ?? 10;
        
        $data = [
            'notes'     => $this->noteModel->orderBy('id', 'DESC')->paginate($limit),
            'pager'     => $this->noteModel->pager->getDetails(),
            'status'    => 200,
            'message'   => 'Notes retrieved successfully'
        ];

        return $this->respond($data, 200);
    }

    public function show($id = null)
    {
        $note = $this->noteModel->find($id);

        if (!$note) {
            return $this->respond(['status' => 404, 'message' => 'Note not found'], 404);
        }

        return $this->respond([
            'status'  => 200,
            'data'    => $note,
            'message' => 'Note found'
        ], 200);
    }

    public function create()
    {
        $rules = [
            'title'   => 'required|min_length[3]|max_length[255]',
            'content' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->respond(['status' => 400, 'message' => $this->validator->getErrors()], 400);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $noteData = [
            'title'   => $input['title'] ?? '',
            'content' => $input['content'] ?? ''
        ];

        $this->noteModel->insert($noteData);
        $noteId = $this->noteModel->getInsertID();

        return $this->respond([
            'status'  => 201,
            'id'      => $noteId,
            'message' => 'Note created successfully'
        ], 201);
    }

    public function update($id = null)
    {
        $note = $this->noteModel->find($id);

        if (!$note) {
            return $this->respond(['status' => 404, 'message' => 'Note not found'], 404);
        }

        $rules = [
            'title'   => 'permit_empty|min_length[3]|max_length[255]',
            'content' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return $this->respond(['status' => 400, 'message' => $this->validator->getErrors()], 400);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $noteData = [];
        if (isset($input['title'])) $noteData['title'] = $input['title'];
        if (isset($input['content'])) {
            $noteData['content'] = $input['content'];
            $noteData['ai_summary'] = null;
           
        }

        if (!empty($noteData)) {
            $this->noteModel->update($id, $noteData);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Note updated successfully'
        ], 200);
    }

    public function delete($id = null)
    {
        $note = $this->noteModel->find($id);

        if (!$note) {
            return $this->respond(['status' => 404, 'message' => 'Note not found'], 404);
        }

        $this->noteModel->delete($id);

        return $this->respond([
            'status'  => 200,
            'message' => 'Note deleted successfully'
        ], 200);
    }

    public function generateSummary($id = null)
    {
        try {
            $note = $this->noteModel->asArray()->find($id);

            if (!$note) {
                return $this->respond(['status' => 404, 'message' => 'Note not found'], 404);
            }

            $noteContent = $note['content'] ?? '';
            
            if (empty(trim($noteContent))) {
                return $this->respond(['status' => 400, 'message' => 'Note content is missing.'], 400);
            }

            $aiSummary = $note['ai_summary'] ?? '';
            
            if (!empty($aiSummary)) {
                return $this->respond([
                    'status'  => 200,
                    'summary' => $aiSummary,
                    'message' => 'Summary retrieved from cache'
                ], 200);
            }
            $apiKey = 'ENTER_YOUR_GEMINI_API_KEY_HERE'; 
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;
            $prompt = "Provide a brief, clean and clear summary of the following note content in 2-3 sentences:\n\n" . $noteContent;
            $postData = [
                'contents' => [['parts' => [['text' => $prompt]]]]
            ];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            
            $response = curl_exec($ch);
            curl_close($ch);

            $result = json_decode($response, true);

            $summaryText = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if ($summaryText) {
                $this->noteModel->update($id, ['ai_summary' => trim($summaryText)]);
                
                return $this->respond([
                    'status'  => 200,
                    'summary' => trim($summaryText),
                    'message' => 'AI Summary generated successfully'
                ], 200);
            }

            return $this->respond(['status' => 500, 'message' => 'Google API did not return a summary.', 'debug' => $result], 500);

        } catch (\Exception $e) {
            return $this->respond(['status' => 500, 'message' => 'Server Exception: ' . $e->getMessage()], 500);
        }
    }

    public function semanticSearch()
    {
        try {
            $query = $this->request->getVar('q');

            if (empty($query)) {
                return $this->respond(['status' => 400, 'message' => 'Search query is required'], 400);
            }
            
            $apiKey = 'ENTER_YOUR_GEMINI_API_KEY_HERE';
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

            $prompt = "Extract 3 to 4 conceptual synonyms or related keywords for the search term: '{$query}'. Output ONLY the keywords separated by spaces, nothing else.";

            $postData = ['contents' => [['parts' => [['text' => $prompt]]]]];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            
            $response = curl_exec($ch);
            curl_close($ch);

            $result = json_decode($response, true);
            
            $aiKeywords = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';
            
            $searchTerm = trim($query . ' ' . $aiKeywords);
            $words = explode(' ', $searchTerm);

            $builder = $this->noteModel->builder();
            
            $builder->groupStart();
            foreach ($words as $word) {
                $word = trim($word);
                if (!empty($word)) {
                    $builder->orLike('title', $word);
                    $builder->orLike('content', $word);
                }
            }
            $builder->groupEnd();

            $notes = $builder->get()->getResultArray();

            return $this->respond([
                'status'   => 200,
                'query'    => $query,
                'ai_words' => trim($aiKeywords),
                'data'     => $notes,
                'message'  => 'Semantic search completed successfully'
            ], 200);

        } catch (\Exception $e) {
            return $this->respond(['status' => 500, 'message' => 'Server Exception: ' . $e->getMessage()], 500);
        }
    }
}