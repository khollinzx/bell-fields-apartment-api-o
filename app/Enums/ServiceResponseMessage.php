<?php
namespace App\Enums;


/**
 * return strings
 */
enum ServiceResponseMessage: string
{
    const RETRIEVED_DATA_SUCCESSFULLY = 'Data was retrieved Successfully!';
    const DELETE_SUCCESSFUL = 'Record deleted successfully.';
    const CAN_NOT_RETRIEVE_RECORD = 'No results found!';
    const APARTMENT_NOT_FOUND = 'Can not fetch apartment!';
    const CAMPAIGN_NOT_FOUND = 'Campaign not fetch apartment!';
    const CAMPAIGN_APARTMENT_EXIST = 'A Campaign with this Apartment already exists!';
    const CAN_NOT_TOGGLE = 'Sorry you can not toggle this campaign, as it has no campaign details set yet!';
    const ALREADY_EXISTS_RECORD = 'a specification already exists for this apartment, to make modifications, kindly use the edit option!';
    const NO_CHECKIN_AND_CHECKOUT_DATE_PASSED = 'Kindly pass a checkin date and checkout date!';
    const NO_EMAIL_AND_PHONE_PASSED = 'Kindly pass an email date and phone number!';
    const UPDATE_ACTION_WAS_SUCCESSFULLY = 'Update action was successfully.';
    const CREATE_ACTION_WAS_SUCCESSFULLY = 'Create action was successfully.';
    const ERROR_OCCURRED = 'Error occurred while performing action!';
    const CANT_PERFORM_ACTION = 'sorry!, you don\'t have the privilege to performing action!';
    const CANT_CANCEL_AGAIN = 'sorry!, this action cannot be perform, due to the following reason: booking status is either [PENDING, CANCELLED, COMPLETED]!';
    const NO_MONNIFY_CREDENTIAL_FOUND = 'Sorry!, please kindly create / add a record monnify profile.';
    const SUB_DOMAIN_NOT_FOUND = 'Unable to validate or retrieve the organization with the sub-domain: ';
    const INVALID_SUB_DOMAIN = 'Invalid sub-domain: ';
    const NOT_NEED_FOR_CHAIRMAN = 'Sorry!, this expense can not be subjected to chairman at his point';
    const PENDING_CHAIRMAN = 'Sorry!, this is already on chairman\'s table.';
    const ACTION_WAS_SUCCESSFULLY = 'Success, Action was successfully.';
    const QR_CODE_WAS_SUCCESSFULLY = 'QR Code was successfully generated, Kindly scan to your preferred Authenticator Device..';
    const EXPENSE_HAS_ALREADY_BEEN_MARKED_AS_PAID = 'This expense has already been marked as paid! .';
    const NOT_YET_APPROVED_FOR_PAYMENT = 'Sorry!, this expense can not be marked as paid, it\'s still in progress.';
    const APPROVAL_PURPOSE_ONLY = 'Sorry!, this action is only suitable for approval stages only.';
    const TURN_OFF_2FA = 'Two Factor Authentication has been turned off.';
    const TURN_ON_2FA = 'Two Factor Authentication has been turned on.';

    /**LOAN PRODUCT SERVICES MESSAGES */
    const FETCH_DATA_ERROR = 'Errors occurred while fetching data';
    const CREATE_LOAN_ERROR = 'Errors Creating loan product';
    const UPDATE_LOAN_ERROR = 'Could not update loan product';
    const UNKNOWN_ERROR = 'Unknown Error';
    const COMPANY_FEE_FETCHED = 'Company Fees retrieved successfully';
    const DATA_RETRIEVED = 'Data retrieved successfully';
    const LOAN_CREATE_OK = 'Loan Created successfully';
    const LOAN_UPDATE_OK = 'Loan Updated successfully';
    const ERROR_IN_OTP = 'Unable to verify one time passcode';

    /**CUSTOMER SERVICE MESSAGES */
    const CUSTOMER_NOT_FOUND = 'Sorry!, Customer details not found.';
}
