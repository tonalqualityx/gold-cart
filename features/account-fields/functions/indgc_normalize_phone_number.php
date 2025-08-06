<?php
/**
 * Normalize phone number by removing all non-numeric characters
 * 
 * @param string $phone Phone number to normalize
 * @return string Normalized phone number with only digits
 */
function indgc_normalize_phone_number($phone) {
    return preg_replace('/[^0-9]/', '', $phone);
}