<div class="col-md-3 col-lg-2 d-md-block bg-white sidebar collapse border-end">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            @auth
                @if (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('admin'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.voters.index') }}">
                            <i class="bi bi-people me-2"></i> Cử tri
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.candidates.index') }}">
                            <i class="bi bi-person-badge me-2"></i> Ứng viên
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.elections.index') }}">
                            <i class="bi bi-calendar-event me-2"></i> Cuộc bầu cử
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.blockchain.index') }}">
                            <i class="bi bi-link-45deg me-2"></i> Blockchain
                        </a>
                    </li>
                @endif

                @if (auth()->user()->hasRole('voter'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('voter.elections.index') }}">
                            <i class="bi bi-check2-square me-2"></i> Bỏ phiếu
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('voter.votes.history') }}">
                            <i class="bi bi-clock-history me-2"></i> Lịch sử bỏ phiếu
                        </a>
                    </li>
                @endif
            @endauth
        </ul>
    </div>
</div>