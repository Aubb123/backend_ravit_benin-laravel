<div class="chat-history-body ps">
    <ul class="list-unstyled chat-history">
        <h5 class="fw-bold text-decoration-underline"> ({{$blog->comments->count()}}) Commentaire(s)</h5>
        
        @foreach($comments as $comment)

        <!-- DIV Avec bordure -->
        <div class="border border-1 border-dark p-3 chat-message mt-2">
            <!-- Commentaire   -->
            <li class="p-3 chat-message @if($comment->etat == false) bg-danger @endif">
                <div class="d-flex overflow-hidden">
                    <div class="user-avatar flex-shrink-0 me-4">
                        <div class="avatar avatar-sm">           
                            @if(str_contains($comment->user->path_img, 'community'))
                                <img class="rounded-circle" src="{{ asset(getEnvFolder() . ($comment->user->path_img ? $comment->user->path_img : pathDefaultUsers()))}}" alt="{{ $comment->user->path_img }}">
                            @elseif(str_contains($comment->user->path_img, 'mobile'))
                                <img class="rounded-circle" src="{{ get_mobileDomains() . getEnvFolder() . ($comment->user->path_img ? $comment->user->path_img : pathDefaultUsers())}}" alt="{{ $comment->user->path_img }}">
                            @else
                                <img class="rounded-circle" src="{{ asset(getEnvFolder() . ($comment->user->path_img ? $comment->user->path_img : pathDefaultUsers()))}}" alt="{{ $comment->user->path_img }}">
                            @endif
                        </div>
                    </div>
                    <div class="chat-message-wrapper flex-grow-1">
                        <a class="text-primary text-primary" href="{{ route('community.users.show', $comment->user->token) }}">{{$comment->user->fullname}}</a>
                        <div class="chat-message-text">
                            <p class="mb-0">{{Str::limit($comment->content, 300)}}</p>
                        </div>
                        <div class="text-body-secondary mt-1">
                            <small>{{ mb_convert_case(\Carbon\Carbon::parse($comment->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</small>
                            <a href="{{ route('community.comments.show', $comment->token) }}" class="badge bg-label-primary"><i class="ri-eye-2-line"></i> Détails</a>
                        </div>
                    </div>
                </div>
            </li>
            <!-- Réponse  -->
            @foreach($comment->replys as $replie)
            <li class="border border-1 border-dark p-3 chat-message mt-2 @if($replie->etat == false) bg-danger @endif">
                <div class="d-flex overflow-hidden">
                    <div class="user-avatar flex-shrink-0 me-4">
                        <div class="avatar avatar-sm">
                            @if(str_contains($replie->user->path_img, 'community'))
                                <img class="rounded-circle" src="{{ asset(getEnvFolder() . ($replie->user->path_img ? $replie->user->path_img : pathDefaultUsers()))}}" alt="{{ $replie->user->path_img }}">
                            @elseif(str_contains($replie->user->path_img, 'mobile'))
                                <img class="rounded-circle" src="{{ get_mobileDomains() . getEnvFolder() . ($replie->user->path_img ? $replie->user->path_img : pathDefaultUsers())}}" alt="{{ $replie->user->path_img }}">
                            @else
                                <img class="rounded-circle" src="{{ asset(getEnvFolder() . ($replie->user->path_img ? $replie->user->path_img : pathDefaultUsers()))}}" alt="{{ $replie->user->path_img }}">
                            @endif
                        </div>
                    </div>
                    <div class="chat-message-wrapper flex-grow-1">
                        <span> Réponse de: <a class="text-primary text-primary" href="{{ route('community.users.show', $replie->user->token) }}">{{$replie->user->fullname}}</a> à <a class="text-primary text-primary" href="{{ route('community.users.show', $replie->comment->user->token) }}">{{$replie->comment->user->fullname}}</a></span>
                        <div class="chat-message-text">
                            <p class="mb-0">{{Str::limit($replie->content, 300)}}</p>
                        </div>
                        <div class="text-body-secondary mt-1">
                            <small>{{ mb_convert_case(\Carbon\Carbon::parse($replie->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</small>
                            <a href="{{ route('community.replies.show', $replie->token) }}" class="badge bg-label-primary"><i class="ri-eye-2-line"></i> Détails</a>
                        </div>
                    </div>
                </div>
            </li>
            @endforeach
        </div>
        
        <hr>

        @endforeach

        {{ $comments->appends(request()->input())->links('vendor.pagination.bootstrap-4') }} 

    </ul>
</div>