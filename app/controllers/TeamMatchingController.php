<?php  
/**  
 * SkillSync - Team Matching Controller  
 * Controller untuk mengelola team matching dan rekomendasi tim  
 */  

class TeamMatchingController {  
    private $conn;  
    private $teamModel;  
    private $userModel;  
    private $authController;  

    public function __construct($conn) {  
        $this->conn = $conn;  
        $this->teamModel = new Team($conn);  
        $this->userModel = new User($conn);  
        $this->authController = new AuthController($conn);  
    }  

    // =====================================================  
    // CREATE TEAM  
    // =====================================================  

    /**  
     * Create new team  
     * @return void  
     */  
    public function createTeam() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get input  
            $input = json_decode(file_get_contents("php://input"), true);  
            $data = Validation::sanitizeArray($input);  

            // Validate team creation data  
            $validation = Validation::validateTeamCreation($data);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Prepare team data  
            $team_data = [  
                'team_name' => $data['team_name'],  
                'description' => $data['description'] ?? null,  
                'max_members' => $data['max_members'] ?? 5,  
                'status' => STATUS_ACTIVE,  
                'created_by' => $user_id  
            ];  

            // Create team  
            $result = $this->teamModel->createTeam($team_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $team_id = $result['team_id'];  

            // Add creator as team leader  
            $this->teamModel->addTeamMember($team_id, $user_id, TEAM_ROLE_LEADER);  

            Utils::logActivity("User ID {$user_id} created team ID {$team_id}");  

            Utils::sendSuccess('Tim berhasil dibuat', [  
                'team_id' => $team_id,  
                'team_name' => $data['team_name']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Create team error', $e);  
            Utils::sendError('Gagal membuat tim', 500);  
        }  
    }  

    // =====================================================  
    // FIND MATCHING TEAM MEMBERS  
    // =====================================================  

    /**  
     * Find team members matching criteria  
     * @return void  
     */  
    public function findMatchingMembers() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get input  
            $input = json_decode(file_get_contents("php://input"), true);  
            $data = Validation::sanitizeArray($input);  

            // Validate required fields  
            if (empty($data['required_skills'])) {  
                Utils::sendValidationError(['required_skills' => 'Skill yang diperlukan tidak boleh kosong']);  
            }  

            if (!is_array($data['required_skills'])) {  
                Utils::sendValidationError(['required_skills' => 'Format skill tidak valid']);  
            }  

            $page = $data['page'] ?? 1;  
            $limit = $data['limit'] ?? 10;  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Build search criteria  
            $criteria = [  
                'required_skills' => $data['required_skills'],  
                'min_proficiency' => $data['min_proficiency'] ?? PROFICIENCY_BEGINNER,  
                'faculty' => $data['faculty'] ?? null,  
                'exclude_user_id' => $user_id  
            ];  

            // Find matching members  
            $members = $this->teamModel->findMatchingMembers($criteria, $limit, $offset);  
            $total = $this->teamModel->countMatchingMembers($criteria);  

            // Calculate compatibility scores  
            $members = $this->calculateCompatibilityScores($user_id, $members, $data['required_skills']);  

            // Sort by compatibility score (descending)  
            usort($members, function($a, $b) {  
                return $b['compatibility_score'] <=> $a['compatibility_score'];  
            });  

            Utils::sendSuccess('Matching members found', [  
                'members' => $members,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Find matching members error', $e);  
            Utils::sendError('Gagal mencari anggota tim', 500);  
        }  
    }  

    /**  
     * Get recommended team members  
     * @return void  
     */  
    public function getRecommendedMembers() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $team_id = $_GET['team_id'] ?? null;  
            if (!$team_id) {  
                Utils::sendValidationError(['team_id' => 'Team ID tidak valid']);  
            }  

            $limit = $_GET['limit'] ?? 10;  

            // Get team info  
            $team = $this->teamModel->getTeamById($team_id);  
            if (!$team) {  
                Utils::sendError('Tim tidak ditemukan', 404);  
            }  

            // Check if user is team member  
            $team_member = $this->teamModel->getTeamMember($team_id, $user_id);  
            if (!$team_member) {  
                Utils::sendError('Anda bukan anggota tim ini', 403);  
            }  

            // Get team members skills  
            $team_members = $this->teamModel->getTeamMembers($team_id);  
            $team_skills = [];  
            foreach ($team_members as $member) {  
                $skills = $this->userModel->getUserSkills($member['user_id']);  
                foreach ($skills as $skill) {  
                    $team_skills[$skill['skill_name']] = $skill['proficiency_level'];  
                }  
            }  

            // Build search criteria  
            $criteria = [  
                'required_skills' => array_keys($team_skills),  
                'min_proficiency' => PROFICIENCY_INTERMEDIATE,  
                'exclude_team_members' => Utils::extractColumn($team_members, 'user_id'),  
                'exclude_user_id' => $user_id  
            ];  

            // Find recommended members  
            $members = $this->teamModel->findRecommendedMembers($criteria, $limit);  

            // Calculate compatibility scores  
            $members = $this->calculateCompatibilityScores($user_id, $members, array_keys($team_skills));  

            // Sort by compatibility score (descending)  
            usort($members, function($a, $b) {  
                return $b['compatibility_score'] <=> $a['compatibility_score'];  
            });  

            Utils::sendSuccess('Recommended members retrieved', [  
                'members' => $members,  
                'total' => count($members)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get recommended members error', $e);  
            Utils::sendError('Gagal mengambil rekomendasi anggota', 500);  
        }  
    }  

    // =====================================================  
    // COMPATIBILITY SCORING  
    // =====================================================  

    /**  
     * Calculate compatibility score for members  
     * @param int $current_user_id  
     * @param array $members  
     * @param array $required_skills  
     * @return array  
     */  
    private function calculateCompatibilityScores($current_user_id, $members, $required_skills) {  
        $scored_members = [];  

        foreach ($members as $member) {  
            $score = 0;  

            // Get member skills  
            $member_skills = $this->userModel->getUserSkills($member['user_id']);  
            $member_skill_map = [];  
            foreach ($member_skills as $skill) {  
                $member_skill_map[$skill['skill_name']] = $skill['proficiency_level'];  
            }  

            // Calculate skill match score (40%)  
            $skill_match_score = 0;  
            $matching_skills = 0;  
            foreach ($required_skills as $skill) {  
                if (isset($member_skill_map[$skill])) {  
                    $matching_skills++;  
                    // Higher proficiency = higher score  
                    $proficiency_score = $this->getProficiencyScore($member_skill_map[$skill]);  
                    $skill_match_score += $proficiency_score;  
                }  
            }  

            if (count($required_skills) > 0) {  
                $skill_match_score = ($skill_match_score / (count($required_skills) * 10)) * 40;  
            }  

            // Calculate interest match score (30%)  
            $current_user_interests = $this->userModel->getUserInterests($current_user_id);  
            $member_interests = $this->userModel->getUserInterests($member['user_id']);  

            $current_interest_names = Utils::extractColumn($current_user_interests, 'interest_name');  
            $member_interest_names = Utils::extractColumn($member_interests, 'interest_name');  

            $matching_interests = count(array_intersect($current_interest_names, $member_interest_names));  
            $total_interests = count(array_unique(array_merge($current_interest_names, $member_interest_names)));  

            $interest_match_score = $total_interests > 0 ? ($matching_interests / $total_interests) * 30 : 0;  

            // Calculate rating score (20%)  
            $member_rating = $this->userModel->getUserAverageRating($member['user_id']);  
            $rating_score = ($member_rating / 5) * 20;  

            // Calculate availability score (10%)  
            $availability_score = 10; // Assume all are available for now  

            // Total compatibility score  
            $total_score = $skill_match_score + $interest_match_score + $rating_score + $availability_score;  

            $member['compatibility_score'] = round($total_score, 2);  
            $member['skill_match'] = $matching_skills . '/' . count($required_skills);  
            $member['interest_match'] = $matching_interests;  
            $member['average_rating'] = round($member_rating, 2);  

            $scored_members[] = $member;  
        }  

        return $scored_members;  
    }  

    /**  
     * Get proficiency score (0-10)  
     * @param string $proficiency_level  
     * @return int  
     */  
    private function getProficiencyScore($proficiency_level) {  
        $scores = [  
            PROFICIENCY_BEGINNER => 4,  
            PROFICIENCY_INTERMEDIATE => 6,  
            PROFICIENCY_ADVANCED => 8,  
            PROFICIENCY_EXPERT => 10  
        ];  

        return $scores[$proficiency_level] ?? 4;  
    }  

    // =====================================================  
    // TEAM MEMBER MANAGEMENT  
    // =====================================================  

    /**  
     * Invite member to team  
     * @return void  
     */  
    public function inviteMember() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get input  
            $input = json_decode(file_get_contents("php://input"), true);  
            $data = Validation::sanitizeArray($input);  

            // Validate required fields  
            $validation = Validation::validateRequired($data, ['team_id', 'member_id']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Get team info  
            $team = $this->teamModel->getTeamById($data['team_id']);  
            if (!$team) {  
                Utils::sendError('Tim tidak ditemukan', 404);  
            }  

            // Check if user is team leader/admin  
            $user_role = $this->teamModel->getTeamMemberRole($data['team_id'], $user_id);  
            if (!in_array($user_role, [TEAM_ROLE_LEADER, TEAM_ROLE_ADMIN])) {  
                Utils::sendError('Anda tidak memiliki izin untuk mengundang anggota', 403);  
            }  

            // Check if team is full  
            $member_count = $this->teamModel->countTeamMembers($data['team_id']);  
            if ($member_count >= $team['max_members']) {  
                Utils::sendError('Tim sudah penuh', 400);  
            }  

            // Check if user already a member  
            $existing_member = $this->teamModel->getTeamMember($data['team_id'], $data['member_id']);  
            if ($existing_member) {  
                Utils::sendError('User sudah menjadi anggota tim', 400);  
            }  

            // Check if already invited  
            $existing_invite = $this->teamModel->getTeamInvitation($data['team_id'], $data['member_id']);  
            if ($existing_invite) {  
                Utils::sendError('User sudah diundang sebelumnya', 400);  
            }  

            // Send invitation  
            $result = $this->teamModel->createTeamInvitation(  
                $data['team_id'],  
                $data['member_id'],  
                $user_id,  
                $data['message'] ?? null  
            );  

            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            // Send notification email  
            $invited_user = $this->userModel->getUserById($data['member_id']);  
            $email_subject = "Undangan Bergabung Tim - {$team['team_name']}";  
            $email_message = "  
            <html>  
                <head>  
                    <title>Undangan Tim</title>  
                </head>  
                <body>  
                    <h2>Anda diundang bergabung dengan tim!</h2>  
                    <p><strong>Tim:</strong> {$team['team_name']}</p>  
                    <p><strong>Deskripsi:</strong> {$team['description']}</p>  
                    <p>Klik link di bawah untuk menerima atau menolak undangan:</p>  
                    <a href='" . BASE_URL . "/team/{$data['team_id']}/invitation/{$result['invitation_id']}'>Lihat Undangan</a>  
                </body>  
            </html>";  

            Utils::sendEmail($invited_user['email'], $email_subject, $email_message);  

            Utils::logActivity("User ID {$user_id} invited user ID {$data['member_id']} to team ID {$data['team_id']}");  

            Utils::sendSuccess('Undangan berhasil dikirim', [  
                'invitation_id' => $result['invitation_id']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Invite member error', $e);  
            Utils::sendError('Gagal mengirim undangan', 500);  
        }  
    }  

    /**  
     * Accept team invitation  
     * @return void  
     */  
    public function acceptInvitation() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get input  
            $input = json_decode(file_get_contents("php://input"), true);  
            $data = Validation::sanitizeArray($input);  

            // Validate  
            if (empty($data['invitation_id'])) {  
                Utils::sendValidationError(['invitation_id' => 'Invitation ID tidak valid']);  
            }  

            // Get invitation  
            $invitation = $this->teamModel->getInvitationById($data['invitation_id']);  
            if (!$invitation) {  
                Utils::sendError('Undangan tidak ditemukan', 404);  
            }  

            // Check if invitation is for current user  
            if ($invitation['member_id'] != $user_id) {  
                Utils::sendError('Undangan ini bukan untuk Anda', 403);  
            }  

            // Check if invitation is still valid  
            if ($invitation['status'] !== INVITATION_STATUS_PENDING) {  
                Utils::sendError('Undangan tidak lagi berlaku', 400);  
            }  

            // Add member to team  
            $add_result = $this->teamModel->addTeamMember($invitation['team_id'], $user_id, TEAM_ROLE_MEMBER);  
            if (!$add_result['success']) {  
                Utils::sendError($add_result['message'], 400);  
            }  

            // Update invitation status  
            $this->teamModel->updateInvitationStatus($data['invitation_id'], INVITATION_STATUS_ACCEPTED);  

            Utils::logActivity("User ID {$user_id} accepted invitation to team ID {$invitation['team_id']}");  

            Utils::sendSuccess('Anda berhasil bergabung dengan tim');  

        } catch (Exception $e) {  
            Utils::logError('Accept invitation error', $e);  
            Utils::sendError('Gagal menerima undangan', 500);  
        }  
    }  

    /**  
     * Reject team invitation  
     * @return void  
     */  
    public function rejectInvitation() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get input  
            $input = json_decode(file_get_contents("php://input"), true);  
            $data = Validation::sanitizeArray($input);  

            // Validate  
            if (empty($data['invitation_id'])) {  
                Utils::sendValidationError(['invitation_id' => 'Invitation ID tidak valid']);  
            }  

            // Get invitation  
            $invitation = $this->teamModel->getInvitationById($data['invitation_id']);  
            if (!$invitation) {  
                Utils::sendError('Undangan tidak ditemukan', 404);  
            }  

            // Check if invitation is for current user  
            if ($invitation['member_id'] != $user_id) {  
                Utils::sendError('Undangan ini bukan untuk Anda', 403);  
            }  

            // Update invitation status  
            $this->teamModel->updateInvitationStatus($data['invitation_id'], INVITATION_STATUS_REJECTED);  

            Utils::logActivity("User ID {$user_id} rejected invitation to team ID {$invitation['team_id']}");  

            Utils::sendSuccess('Undangan berhasil ditolak');  

        } catch (Exception $e) {  
            Utils::logError('Reject invitation error', $e);  
            Utils::sendError('Gagal menolak undangan', 500);  
        }  
    }  

    /**  
     * Get pending invitations  
     * @return void  
     */  
    public function getPendingInvitations() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get invitations  
            $invitations = $this->teamModel->getPendingInvitations($user_id, $limit, $offset);  
            $total = $this->teamModel->countPendingInvitations($user_id);  

            Utils::sendSuccess('Pending invitations retrieved', [  
                'invitations' => $invitations,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get pending invitations error', $e);  
            Utils::sendError('Gagal mengambil undangan', 500);  
        }  
    }  

    /**  
     * Remove team member  
     * @return void  
     */  
    public function removeMember() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get parameters  
            $team_id = $_GET['team_id'] ?? null;  
            $member_id = $_GET['member_id'] ?? null;  

            if (!$team_id || !$member_id) {  
                Utils::sendValidationError(['team_id' => 'Team ID tidak valid', 'member_id' => 'Member ID tidak valid']);  
            }  

            // Check if user is team leader/admin  
            $user_role = $this->teamModel->getTeamMemberRole($team_id, $user_id);  
            if (!in_array($user_role, [TEAM_ROLE_LEADER, TEAM_ROLE_ADMIN])) {  
                Utils::sendError('Anda tidak memiliki izin untuk menghapus anggota', 403);  
            }  

            // Check if trying to remove self as leader  
            if ($user_id == $member_id && $user_role === TEAM_ROLE_LEADER) {  
                Utils::sendError('Anda tidak bisa menghapus diri sendiri sebagai leader', 400);  
            }  

            // Remove member  
            $result = $this->teamModel->removeTeamMember($team_id, $member_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} removed user ID {$member_id} from team ID {$team_id}");  

            Utils::sendSuccess('Anggota berhasil dihapus dari tim');  

        } catch (Exception $e) {  
            Utils::logError('Remove member error', $e);  
            Utils::sendError('Gagal menghapus anggota', 500);  
        }  
    }  

    /**  
     * Leave team  
     * @return void  
     */  
    public function leaveTeam() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get team ID  
            $team_id = $_GET['team_id'] ?? null;  
            if (!$team_id) {  
                Utils::sendValidationError(['team_id' => 'Team ID tidak valid']);  
            }  

            // Check if user is member  
            $team_member = $this->teamModel->getTeamMember($team_id, $user_id);  
            if (!$team_member) {  
                Utils::sendError('Anda bukan anggota tim ini', 403);  
            }  

            // Check if is only leader  
            if ($team_member['role'] === TEAM_ROLE_LEADER) {  
                $leader_count = $this->teamModel->countTeamLeaders($team_id);  
                if ($leader_count <= 1) {  
                    Utils::sendError('Anda adalah satu-satunya leader, tidak bisa meninggalkan tim', 400);  
                }  
            }  

            // Remove member  
            $result = $this->teamModel->removeTeamMember($team_id, $user_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} left team ID {$team_id}");  

            Utils::sendSuccess('Anda berhasil meninggalkan tim');  

        } catch (Exception $e) {  
            Utils::logError('Leave team error', $e);  
            Utils::sendError('Gagal meninggalkan tim', 500);  
        }  
    }  

    // =====================================================  
    // TEAM SEARCH & RECOMMENDATIONS  
    // =====================================================  

    /**  
     * Search for teams  
     * @return void  
     */  
    public function searchTeams() {  
        try {  
            $keyword = $_GET['keyword'] ?? '';  
            $status = $_GET['status'] ?? STATUS_ACTIVE;  
            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Search teams  
            $teams = $this->teamModel->searchTeams($keyword, $status, $limit, $offset);  
            $total = $this->teamModel->countSearchTeams($keyword, $status);  

            Utils::sendSuccess('Teams found', [  
                'teams' => $teams,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Search teams error', $e);  
            Utils::sendError('Gagal mencari tim', 500);  
        }  
    }  

    /**  
     * Get recommended teams for user  
     * @return void  
     */  
    public function getRecommendedTeams() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $limit = $_GET['limit'] ?? 10;  

            // Get user skills  
            $user_skills = $this->userModel->getUserSkills($user_id);  
            $skill_names = Utils::extractColumn($user_skills, 'skill_name');  

            // Get recommended teams  
            $teams = $this->teamModel->getRecommendedTeams($skill_names, $limit);  

            // Calculate match scores  
            $scored_teams = [];  
            foreach ($teams as $team) {  
                $team_members = $this->teamModel->getTeamMembers($team['id']);  
                $team_skills = [];  
                foreach ($team_members as $member) {  
                    $skills = $this->userModel->getUserSkills($member['user_id']);  
                    foreach ($skills as $skill) {  
                        if (!isset($team_skills[$skill['skill_name']])) {  
                            $team_skills[$skill['skill_name']] = $skill['proficiency_level'];  
                        }  
                    }  
                }  

                // Calculate skill match  
                $matching_skills = count(array_intersect($skill_names, array_keys($team_skills)));  
                $team['skill_match'] = $matching_skills . '/' . count($skill_names);  
                $team['member_count'] = count($team_members);  
                $team['available_spots'] = $team['max_members'] - $team['member_count'];  

                $scored_teams[] = $team;  
            }  

            Utils::sendSuccess('Recommended teams retrieved', [  
                'teams' => $scored_teams,  
                'total' => count($scored_teams)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get recommended teams error', $e);  
            Utils::sendError('Gagal mengambil rekomendasi tim', 500);  
        }  
    }  

    // =====================================================  
    // TEAM STATISTICS  
    // =====================================================  

    /**  
     * Get team statistics  
     * @return void  
     */  
    public function getTeamStats() {  
        try {  
            $team_id = $_GET['team_id'] ?? null;  
            if (!$team_id) {  
                Utils::sendValidationError(['team_id' => 'Team ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Check if user is team member  
            $team_member = $this->teamModel->getTeamMember($team_id, $user_id);  
            if (!$team_member) {  
                Utils::sendError('Anda bukan anggota tim ini', 403);  
            }  

            $stats = $this->teamModel->getTeamStats($team_id);  

            Utils::sendSuccess('Team statistics retrieved', $stats);  

        } catch (Exception $e) {  
            Utils::logError('Get team stats error', $e);  
            Utils::sendError('Gagal mengambil statistik tim', 500);  
        }  
    }  

    /**  
     * Get team member compatibility  
     * @return void  
     */  
    public function getTeamCompatibility() {  
        try {  
            $team_id = $_GET['team_id'] ?? null;  
            if (!$team_id) {  
                Utils::sendValidationError(['team_id' => 'Team ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Check if user is team member  
            $team_member = $this->teamModel->getTeamMember($team_id, $user_id);  
            if (!$team_member) {  
                Utils::sendError('Anda bukan anggota tim ini', 403);  
            }  

            // Get team members  
            $team_members = $this->teamModel->getTeamMembers($team_id);  

            // Calculate team compatibility  
            $overall_compatibility = 0;  
            $compatibility_details = [];  

            $total_pairs = 0;  
            $total_score = 0;  

            for ($i = 0; $i < count($team_members); $i++) {  
                for ($j = $i + 1; $j < count($team_members); $j++) {  
                    $member1 = $team_members[$i];  
                    $member2 = $team_members[$j];  

                    // Calculate pairwise compatibility  
                    $score = $this->calculateMemberCompatibility($member1['user_id'], $member2['user_id']);  
                    
                    $compatibility_details[] = [  
                        'member1' => [  
                            'id' => $member1['user_id'],  
                            'name' => $member1['name']  
                        ],  
                        'member2' => [  
                            'id' => $member2['user_id'],  
                            'name' => $member2['name']  
                        ],  
                        'compatibility_score' => round($score, 2)  
                    ];  

                    $total_score += $score;  
                    $total_pairs++;  
                }  
            }  
            
                        if ($total_pairs > 0) {
                $overall_compatibility = $total_score / $total_pairs;
            }

            Utils::sendSuccess('Team compatibility retrieved', [
                'overall_compatibility_score' => round($overall_compatibility, 2),
                'member_count' => count($team_members),
                'total_pairs' => $total_pairs,
                'compatibility_details' => $compatibility_details
            ]);

        } catch (Exception $e) {
            Utils::logError('Get team compatibility error', $e);
            Utils::sendError('Gagal mengambil kompatibilitas tim', 500);
        }
    }

    /**
     * Calculate compatibility between two members
     * @param int $user_id1
     * @param int $user_id2
     * @return float
     */
    private function calculateMemberCompatibility($user_id1, $user_id2) {
        // Get both users' data
        $user1 = $this->userModel->getUserById($user_id1);
        $user2 = $this->userModel->getUserById($user_id2);

        $skills1 = $this->userModel->getUserSkills($user_id1);
        $skills2 = $this->userModel->getUserSkills($user_id2);

        $interests1 = $this->userModel->getUserInterests($user_id1);
        $interests2 = $this->userModel->getUserInterests($user_id2);

        // Skill compatibility (50%)
        $skill_names1 = Utils::extractColumn($skills1, 'skill_name');
        $skill_names2 = Utils::extractColumn($skills2, 'skill_name');
        $matching_skills = count(array_intersect($skill_names1, $skill_names2));
        $total_skills = count(array_unique(array_merge($skill_names1, $skill_names2)));
        $skill_compatibility = $total_skills > 0 ? ($matching_skills / $total_skills) * 50 : 0;

        // Interest compatibility (30%)
        $interest_names1 = Utils::extractColumn($interests1, 'interest_name');
        $interest_names2 = Utils::extractColumn($interests2, 'interest_name');
        $matching_interests = count(array_intersect($interest_names1, $interest_names2));
        $total_interests = count(array_unique(array_merge($interest_names1, $interest_names2)));
        $interest_compatibility = $total_interests > 0 ? ($matching_interests / $total_interests) * 30 : 0;

        // Communication style compatibility (10%)
        // Assuming both are from same faculty = better communication
        $communication_compatibility = ($user1['faculty'] === $user2['faculty']) ? 10 : 5;

        // Availability compatibility (10%)
        $availability_compatibility = 10;

        $total_compatibility = $skill_compatibility + $interest_compatibility + 
                              $communication_compatibility + $availability_compatibility;

        return $total_compatibility;
    }

    // =====================================================
    // TEAM INFORMATION
    // =====================================================

    /**
     * Get team details
     * @return void
     */
    public function getTeamDetails() {
        try {
            $team_id = $_GET['team_id'] ?? null;
            if (!$team_id) {
                Utils::sendValidationError(['team_id' => 'Team ID tidak valid']);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Check if user is team member
            $team_member = $this->teamModel->getTeamMember($team_id, $user_id);
            if (!$team_member) {
                Utils::sendError('Anda bukan anggota tim ini', 403);
            }

            // Get team info
            $team = $this->teamModel->getTeamById($team_id);
            if (!$team) {
                Utils::sendError('Tim tidak ditemukan', 404);
            }

            // Get team members
            $members = $this->teamModel->getTeamMembers($team_id);

            // Get team projects
            $projects = $this->teamModel->getTeamProjects($team_id);

            Utils::sendSuccess('Team details retrieved', [
                'team' => $team,
                'members' => $members,
                'member_count' => count($members),
                'available_spots' => $team['max_members'] - count($members),
                'projects' => $projects,
                'project_count' => count($projects)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get team details error', $e);
            Utils::sendError('Gagal mengambil detail tim', 500);
        }
    }

    /**
     * Get team members
     * @return void
     */
    public function getTeamMembers() {
        try {
            $team_id = $_GET['team_id'] ?? null;
            if (!$team_id) {
                Utils::sendValidationError(['team_id' => 'Team ID tidak valid']);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Check if user is team member
            $team_member = $this->teamModel->getTeamMember($team_id, $user_id);
            if (!$team_member) {
                Utils::sendError('Anda bukan anggota tim ini', 403);
            }

            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get members
            $members = $this->teamModel->getTeamMembers($team_id, $limit, $offset);
            $total = $this->teamModel->countTeamMembers($team_id);

            // Enhance member data with skills
            foreach ($members as &$member) {
                $member['skills'] = $this->userModel->getUserSkills($member['user_id']);
                $member['rating'] = $this->userModel->getUserAverageRating($member['user_id']);
            }

            Utils::sendSuccess('Team members retrieved', [
                'members' => $members,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get team members error', $e);
            Utils::sendError('Gagal mengambil anggota tim', 500);
        }
    }

    /**
     * Update team member role
     * @return void
     */
    public function updateMemberRole() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);
            $data = Validation::sanitizeArray($input);

            // Validate required fields
            $validation = Validation::validateRequired($data, ['team_id', 'member_id', 'new_role']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Check if user is team leader/admin
            $user_role = $this->teamModel->getTeamMemberRole($data['team_id'], $user_id);
            if (!in_array($user_role, [TEAM_ROLE_LEADER, TEAM_ROLE_ADMIN])) {
                Utils::sendError('Anda tidak memiliki izin untuk mengubah role', 403);
            }

            // Validate new role
            $valid_roles = [TEAM_ROLE_MEMBER, TEAM_ROLE_ADMIN];
            if (!in_array($data['new_role'], $valid_roles)) {
                Utils::sendValidationError(['new_role' => 'Role tidak valid']);
            }

            // Update member role
            $result = $this->teamModel->updateMemberRole($data['team_id'], $data['member_id'], $data['new_role']);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} updated role for user ID {$data['member_id']} in team ID {$data['team_id']}");

            Utils::sendSuccess('Role anggota berhasil diubah');

        } catch (Exception $e) {
            Utils::logError('Update member role error', $e);
            Utils::sendError('Gagal mengubah role anggota', 500);
        }
    }

    // =====================================================
    // TEAM UPDATES
    // =====================================================

    /**
     * Update team information
     * @return void
     */
    public function updateTeam() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);
            $data = Validation::sanitizeArray($input);

            // Validate required fields
            if (empty($data['team_id'])) {
                Utils::sendValidationError(['team_id' => 'Team ID tidak valid']);
            }

            // Check if user is team leader
            $user_role = $this->teamModel->getTeamMemberRole($data['team_id'], $user_id);
            if ($user_role !== TEAM_ROLE_LEADER) {
                Utils::sendError('Hanya leader yang bisa mengubah informasi tim', 403);
            }

            // Validate team update
            $validation = Validation::validateTeamCreation($data);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Update team
            $update_data = [];
            if (!empty($data['team_name'])) {
                $update_data['team_name'] = $data['team_name'];
            }
            if (isset($data['description'])) {
                $update_data['description'] = $data['description'];
            }
            if (isset($data['max_members'])) {
                $update_data['max_members'] = $data['max_members'];
            }

            $result = $this->teamModel->updateTeam($data['team_id'], $update_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} updated team ID {$data['team_id']}");

            Utils::sendSuccess('Informasi tim berhasil diupdate');

        } catch (Exception $e) {
            Utils::logError('Update team error', $e);
            Utils::sendError('Gagal mengupdate tim', 500);
        }
    }

    /**
     * Delete team
     * @return void
     */
    public function deleteTeam() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get team ID
            $team_id = $_GET['team_id'] ?? null;
            if (!$team_id) {
                Utils::sendValidationError(['team_id' => 'Team ID tidak valid']);
            }

            // Check if user is team creator/leader
            $team = $this->teamModel->getTeamById($team_id);
            if ($team['created_by'] !== $user_id) {
                Utils::sendError('Hanya pembuat tim yang bisa menghapus tim', 403);
            }

            // Delete team
            $result = $this->teamModel->deleteTeam($team_id);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} deleted team ID {$team_id}");

            Utils::sendSuccess('Tim berhasil dihapus');

        } catch (Exception $e) {
            Utils::logError('Delete team error', $e);
            Utils::sendError('Gagal menghapus tim', 500);
        }
    }

    // =====================================================
    // USER TEAMS
    // =====================================================

    /**
     * Get user's teams
     * @return void
     */
    public function getUserTeams() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;
            $status = $_GET['status'] ?? STATUS_ACTIVE;

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get teams
            $teams = $this->teamModel->getUserTeams($user_id, $status, $limit, $offset);
            $total = $this->teamModel->countUserTeams($user_id, $status);

            // Enhance team data
            foreach ($teams as &$team) {
                $member_count = $this->teamModel->countTeamMembers($team['id']);
                $team['member_count'] = $member_count;
                $team['available_spots'] = $team['max_members'] - $member_count;
            }

            Utils::sendSuccess('User teams retrieved', [
                'teams' => $teams,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get user teams error', $e);
            Utils::sendError('Gagal mengambil tim pengguna', 500);
        }
    }

    /**
     * Get active teams count for user
     * @return void
     */
    public function getUserTeamsCount() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $active_count = $this->teamModel->countUserTeams($user_id, STATUS_ACTIVE);
            $completed_count = $this->teamModel->countUserTeams($user_id, STATUS_COMPLETED);

            Utils::sendSuccess('Teams count retrieved', [
                'active_teams' => $active_count,
                'completed_teams' => $completed_count,
                'total_teams' => $active_count + $completed_count
            ]);

        } catch (Exception $e) {
            Utils::logError('Get user teams count error', $e);
            Utils::sendError('Gagal mengambil jumlah tim', 500);
        }
    }

    // =====================================================
    // MATCHING ALGORITHM
    // =====================================================

    /**
     * Advanced team matching with multiple criteria
     * @return void
     */
    public function advancedMatching() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);
            $data = Validation::sanitizeArray($input);

            // Get user data
            $user = $this->userModel->getUserById($user_id);
            $user_skills = $this->userModel->getUserSkills($user_id);
            $user_interests = $this->userModel->getUserInterests($user_id);

            // Build matching criteria
            $skill_names = Utils::extractColumn($user_skills, 'skill_name');
            $interest_names = Utils::extractColumn($user_interests, 'interest_name');

            // Get potential members
            $criteria = [
                'required_skills' => $skill_names,
                'interests' => $interest_names,
                'faculty' => $user['faculty'],
                'exclude_user_id' => $user_id
            ];

            $potential_members = $this->teamModel->findMatchingMembers($criteria, 100);

            // Calculate advanced compatibility scores
            $scored_members = [];

            foreach ($potential_members as $member) {
                $compatibility_score = $this->calculateAdvancedCompatibility(
                    $user_id,
                    $member['user_id'],
                    $skill_names,
                    $interest_names,
                    $data
                );

                if ($compatibility_score['overall_score'] >= 50) { // Only include members with 50%+ compatibility
                    $member['compatibility_score'] = round($compatibility_score['overall_score'], 2);
                    $member['compatibility_breakdown'] = $compatibility_score['breakdown'];
                    $scored_members[] = $member;
                }
            }

            // Sort by compatibility score
            usort($scored_members, function($a, $b) {
                return $b['compatibility_score'] <=> $a['compatibility_score'];
            });

            // Group into recommended teams
            $recommended_teams = $this->buildRecommendedTeams($scored_members, $data);

            Utils::sendSuccess('Advanced matching results', [
                'recommended_teams' => $recommended_teams,
                'top_members' => array_slice($scored_members, 0, 10),
                'total_potential_members' => count($scored_members)
            ]);

        } catch (Exception $e) {
            Utils::logError('Advanced matching error', $e);
            Utils::sendError('Gagal melakukan advanced matching', 500);
        }
    }

    /**
     * Calculate advanced compatibility score
     * @param int $user_id1
     * @param int $user_id2
     * @param array $user_skills
     * @param array $user_interests
     * @param array $weights
     * @return array
     */
    private function calculateAdvancedCompatibility($user_id1, $user_id2, $user_skills, $user_interests, $weights = []) {
        // Default weights
        $weights = array_merge([
            'skill_weight' => 40,
            'interest_weight' => 25,
            'rating_weight' => 15,
            'faculty_weight' => 10,
            'communication_weight' => 10
        ], $weights);

        $breakdown = [];

        // 1. Skill compatibility
        $member_skills = $this->userModel->getUserSkills($user_id2);
        $member_skill_names = Utils::extractColumn($member_skills, 'skill_name');
        $matching_skills = count(array_intersect($user_skills, $member_skill_names));
        $total_skills = count(array_unique(array_merge($user_skills, $member_skill_names)));
        $skill_score = $total_skills > 0 ? ($matching_skills / $total_skills) * 100 : 0;
        $breakdown['skill_compatibility'] = round($skill_score, 2);

        // 2. Interest compatibility
        $member_interests = $this->userModel->getUserInterests($user_id2);
        $member_interest_names = Utils::extractColumn($member_interests, 'interest_name');
        $matching_interests = count(array_intersect($user_interests, $member_interest_names));
        $total_interests = count(array_unique(array_merge($user_interests, $member_interest_names)));
        $interest_score = $total_interests > 0 ? ($matching_interests / $total_interests) * 100 : 0;
        $breakdown['interest_compatibility'] = round($interest_score, 2);

        // 3. Rating score
        $member_rating = $this->userModel->getUserAverageRating($user_id2);
        $rating_score = ($member_rating / 5) * 100;
        $breakdown['rating_score'] = round($rating_score, 2);

        // 4. Faculty compatibility
        $user1 = $this->userModel->getUserById($user_id1);
        $user2 = $this->userModel->getUserById($user_id2);
        $faculty_score = ($user1['faculty'] === $user2['faculty']) ? 100 : 50;
        $breakdown['faculty_compatibility'] = $faculty_score;

        // 5. Communication style (based on academic year proximity)
        $year_diff = abs($user1['academic_year'] - $user2['academic_year']);
        $communication_score = $year_diff <= 1 ? 100 : (100 - ($year_diff * 15));
        $communication_score = max(0, $communication_score);
        $breakdown['communication_compatibility'] = round($communication_score, 2);

        // Calculate weighted overall score
        $overall_score = (
            ($skill_score * $weights['skill_weight'] / 100) +
            ($interest_score * $weights['interest_weight'] / 100) +
            ($rating_score * $weights['rating_weight'] / 100) +
            ($faculty_score * $weights['faculty_weight'] / 100) +
            ($communication_score * $weights['communication_weight'] / 100)
        );

        return [
            'overall_score' => round($overall_score, 2),
            'breakdown' => $breakdown
        ];
    }

    /**
     * Build recommended teams from matched members
     * @param array $members
     * @param array $options
     * @return array
     */
    private function buildRecommendedTeams($members, $options = []) {
        $recommended_teams = [];
        $team_size = $options['preferred_team_size'] ?? 5;
        $num_teams = ceil(count($members) / $team_size);

        for ($i = 0; $i < min($num_teams, 5); $i++) { // Max 5 team recommendations
            $team_members = array_slice($members, $i * $team_size, $team_size);
            
            if (empty($team_members)) {
                break;
            }

            // Calculate team chemistry
            $team_chemistry = 0;
            $pairs = 0;
            
            for ($j = 0; $j < count($team_members); $j++) {
                for ($k = $j + 1; $k < count($team_members); $k++) {
                    $team_chemistry += $this->calculateMemberCompatibility(
                        $team_members[$j]['user_id'],
                        $team_members[$k]['user_id']
                    );
                    $pairs++;
                }
            }

            if ($pairs > 0) {
                $team_chemistry = $team_chemistry / $pairs;
            }

            $recommended_teams[] = [
                'team_composition' => [
                    'members' => array_map(function($m) {
                        return [
                            'user_id' => $m['user_id'],
                            'name' => $m['name'],
                            'compatibility_score' => $m['compatibility_score']
                        ];
                    }, $team_members),
                    'team_chemistry' => round($team_chemistry, 2),
                    'average_compatibility' => round(
                        array_sum(array_column($team_members, 'compatibility_score')) / count($team_members),
                        2
                    )
                ]
            ];
        }

        return $recommended_teams;
    }

    // =====================================================
    // TEAM ANALYTICS
    // =====================================================

    /**
     * Get team analytics
     * @return void
     */
    public function getTeamAnalytics() {
        try {
            $team_id = $_GET['team_id'] ?? null;
            if (!$team_id) {
                Utils::sendValidationError(['team_id' => 'Team ID tidak valid']);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Check if user is team member
            $team_member = $this->teamModel->getTeamMember($team_id, $user_id);
            if (!$team_member) {
                Utils::sendError('Anda bukan anggota tim ini', 403);
            }

            // Get analytics data
            $analytics = [
                'team_info' => $this->teamModel->getTeamById($team_id),
                'member_stats' => $this->teamModel->getTeamMemberStats($team_id),
                'project_stats' => $this->teamModel->getTeamProjectStats($team_id),
                'performance_metrics' => $this->teamModel->getTeamPerformanceMetrics($team_id),
                'skill_distribution' => $this->getTeamSkillDistribution($team_id)
            ];

            Utils::sendSuccess('Team analytics retrieved', $analytics);

        } catch (Exception $e) {
            Utils::logError('Get team analytics error', $e);
            Utils::sendError('Gagal mengambil analitik tim', 500);
        }
    }

    /**
     * Get team skill distribution
     * @param int $team_id
     * @return array
     */
    private function getTeamSkillDistribution($team_id) {
        $team_members = $this->teamModel->getTeamMembers($team_id);
        $skill_distribution = [];

        foreach ($team_members as $member) {
            $skills = $this->userModel->getUserSkills($member['user_id']);
            foreach ($skills as $skill) {
                if (!isset($skill_distribution[$skill['skill_name']])) {
                    $skill_distribution[$skill['skill_name']] = [
                        'count' => 0,
                        'levels' => []
                    ];
                }
                $skill_distribution[$skill['skill_name']]['count']++;
                $skill_distribution[$skill['skill_name']]['levels'][] = $skill['proficiency_level'];
            }
        }

        return $skill_distribution;
    }
}

?>