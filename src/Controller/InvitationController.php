<?php

declare(strict_types=1);

namespace App\Controller;

use App\Request;
use App\Response;
use App\Model\InvitationModel;
use App\Model\UserModel;
use App\Model\CoupleModel;
use App\Exception\ValidationException;
use App\Exception\NotFoundException;

class InvitationController
{
    private InvitationModel $repo;
    private UserModel $userRepo;
    private CoupleModel $coupleRepo;



    public function __construct()
    {
        $this->repo = new InvitationModel();
        $this->userRepo = new UserModel();
        $this->coupleRepo = new CoupleModel();
    }


    public function addInvite(Request $request): void
    {

        $data = $request->getBody() ?? [];

        $errors = [];
        if (empty($data['userId'])) $errors['userId'] = 'User ID is required';
        if (empty($data['token'])) $errors['token'] = 'Invitation Token is required';
        if (empty($data['email'])) $errors['email'] = 'Email is required';
        if (empty($data['anniversary'])) $errors['anniversary'] = 'anniversary is required';
        if (empty($data['relationshipStatus'])) $errors['relationshipStatus'] = 'relationshipStatus is required';
        if ($errors) throw new ValidationException($errors);

        $existing = $this->repo->findbyId((string)$data['userId']);
        if ($existing) {
            // delete existing invitation if it exists
            $this->repo->delete($existing['id']);
        }

        $id = $this->repo->create([
            'inviter_user_id' => $data['userId'],
            'invitee_email'       => $data['email'],
            'invite_token_hash'       => $data['token'],
            'relationship_start_date'       => $data['anniversary'],
            'relationship_status'       => $data['relationshipStatus'],
        ]);

        $invite = $this->repo->find($id);
        Response::success($invite, 'Invite created', 201);
    }

    public function checkStatus(Request $request): void
    {
        $userId = $request->getQuery('userId');
        if (!$userId) throw new ValidationException(['userId' => 'userId is required']);

        $invite = $this->repo->findbyId($userId);
        if ($invite) {
            // check if invite is expired

            if (strtotime($invite['created_at']) < strtotime('-7 days')) {
                Response::success([
                    'expired' => 'true',
                    'exists' => 'true',
                    'invite' => $invite
                ]);
            } else {
                Response::success([
                    'expired' => 'false',
                    'exists' => 'true',
                    'invite' => $invite
                ]);
            }
        } else {
            Response::success([
                'exists' => 'false'
            ]);
        }
    }

    public function verifyInvite(Request $request): void
    {

        $data = $request->getBody() ?? [];

        $errors = [];
        if (empty($data['userId'])) $errors['userId'] = 'User ID is required';
        if (empty($data['token'])) $errors['token'] = 'Invitation Token is required';
        if ($errors) throw new ValidationException($errors);



        $invite = $this->repo->findbyToken($data['token']);

        if ($invite) {
            // update invite row status to matched and add accepted_by_user_id to userId
            // insert into couples table
            // update both users in the table 'paired' to true

            $this->repo->update($invite['id'], [
                'status' => 'accepted',
                'accepted_by_user_id' => $data['userId']
            ]);

            $this->coupleRepo->create([
                'user_one_id' => $invite['inviter_user_id'],
                'user_two_id' => $data['userId'],
                'relationship_start_date' => $invite['relationship_start_date'],
                'relationship_status' => $invite['relationship_status']
            ]);

            $this->userRepo->update($invite['inviter_user_id'], [
                'paired' => true
            ]);

            $this->userRepo->update($data['userId'], [
                'paired' => true
            ]);

            $partner = $this->userRepo->findBy('id', $invite['inviter_user_id']);


            Response::success([
                'partner' => [
                    'avatar_url' => $partner['avatar_url']
                ],
                'relationship' => [
                    'anniversary' => $invite['relationship_start_date'],
                    'relationship_status' => $invite['relationship_status']
                ]
            ]);
        } else {
            // respond, token not found
            Response::error('Invitation not found', 404);
        }
    }
}
