<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////

    public function backend_comments_index(): View
    {
        $comments = Comment::get();
        return view('backend/pages/comments/index', compact('comments'));
    }

    public function backend_comments_show($token): View|RedirectResponse
    {
        $comment = Comment::where('token', $token)->firstOrFail();
        if($comment->commentable){
            $replies = $comment->replys;
            return view('backend/pages/comments/show', compact('comment', 'replies'));
        }else{
            return redirect()->back()->with('info', "Référence du commentaire non trouvé: 'blog' ou  ");
        }
    }

    public function backend_comments_update(Request $request, $token): RedirectResponse
    {
        $comment = Comment::where('token', $token)->firstOrFail();

        $validatedData = $request->validate([
            'etat' => ['required','in:0,1'], // 0 = Masqué 1 = Démasqué
        ]);

        if($comment->commentable){

            if ($validatedData['etat'] == 0) {
                Comment::where('token', $token)->update([  
                    'etat' => false,
                    'updated_at' => getDateTime(), 
                ]);

                return redirect()->route('backend.comments.show', $comment->token)->with('success', 'Commentaire masqué avec succès.');
            } 
            
            if ($validatedData['etat'] == 1) {
                Comment::where('token', $token)->update([  
                    'etat' => true,
                    'updated_at' => getDateTime(), 
                ]);

                return redirect()->route('backend.comments.show', $comment->token)->with('success', 'Commentaire démasqué avec succès.');
            }
            
        }else{
            return redirect()->back()->with('info', "Référence du commentaire non trouvé: 'blog', 'formation', ou 'chapitre' ");
        }
    }

    public function backend_comments_destroy($token): RedirectResponse
    {
        $comment = Comment::where('token', $token)->firstOrFail();

        // Vérifier si aucune réponse n'est liée au commentaire
        if($comment->replys->count() > 0){
            return redirect()->back()->with('warning', "Veuillez supprimer toutes les réponses liées a ce commentaire avant de procéder a la suppression du commentaire.");
        }

        if($comment->etat == true){
            return redirect()->back()->with('error', "Veuillez masqué le commentaire, avant de procéder à sa suppression.");
        }

        if($comment->etat == false){
           //Suppression
           destroy_function($comment, 'Commentaires');

           return redirect()->route('backend.comments.index')->with('success', "Commentaire supprimer avec succès");
        }
    }

    // ...

    public function backend_comments_replies($token): View
    {
        $comment = Comment::where('token', $token)->firstOrFail();
        $replies = $comment->replys;

        return view('backend/pages/comments/others/replies', compact('comment', 'replies'));

        // $repliesCount = \App\Models\Reply::whereIn('comment_id', $comment->comments()->pluck('id'))->count();

    }

    // Function community ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function community ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function community ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function community ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function community ///////////////////////////////

    public function community_comments_index(): View
    {
        $comments = Comment::get();
        return view('community/pages/comments/index', compact('comments'));
    }

    public function community_comments_show($token): View|RedirectResponse
    {
        $comment = Comment::where('token', $token)->firstOrFail();
        if($comment->commentable){
            $replies = $comment->replys;
            return view('community/pages/comments/show', compact('comment', 'replies'));
        }else{
            return redirect()->back()->with('info', "Référence du commentaire non trouvé: 'blog' ou  ");
        }
    }

    public function community_comments_update(Request $request, $token): RedirectResponse
    {
        $comment = Comment::where('token', $token)->firstOrFail();

        $validatedData = $request->validate([
            'etat' => ['required','in:0,1'], // 0 = Masqué 1 = Démasqué
        ]);

        if($comment->commentable){

            if ($validatedData['etat'] == 0) {
                Comment::where('token', $token)->update([  
                    'etat' => false,
                    'updated_at' => getDateTime(), 
                ]);

                return redirect()->route('community.comments.show', $comment->token)->with('success', 'Commentaire masqué avec succès.');
            } 
            
            if ($validatedData['etat'] == 1) {
                Comment::where('token', $token)->update([  
                    'etat' => true,
                    'updated_at' => getDateTime(), 
                ]);

                return redirect()->route('community.comments.show', $comment->token)->with('success', 'Commentaire démasqué avec succès.');
            }
            
        }else{
            return redirect()->back()->with('info', "Référence du commentaire non trouvé: 'blog', 'formation', ou 'chapitre' ");
        }
    }

    // ...

    public function community_comments_replies($token): View
    {
        $comment = Comment::where('token', $token)->firstOrFail();
        $replies = $comment->replys;

        return view('community/pages/comments/others/replies', compact('comment', 'replies'));

        // $repliesCount = \App\Models\Reply::whereIn('comment_id', $comment->comments()->pluck('id'))->count();

    }

}
