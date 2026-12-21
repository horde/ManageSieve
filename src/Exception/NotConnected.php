<?php

/**
 * Copyright 2015-2026 The Horde Project (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (BSD). If you
 * did not receive this file, see http://www.horde.org/licenses/bsd.
 *
 * @author    Jan Schneider <jan@horde.org>
 * @category  Horde
 * @license   http://www.horde.org/licenses/bsd BSD
 * @package   ManageSieve
 */

namespace Horde\ManageSieve\Exception;

use Horde\ManageSieve\Exception as ManageSieveException;

/**
 * Exception thrown if the server should be connected but isn't.
 *
 * @author    Jan Schneider <jan@horde.org>
 * @category  Horde
 * @copyright 2015-2026 The Horde Project
 * @license   http://www.horde.org/licenses/bsd BSD
 * @package   ManageSieve
 */
class NotConnected extends ManageSieveException
{
    /**
     * Exception constructor.
     *
     * @param mixed $message  The exception message, or an Exception object.
     */
    public function __construct($message = 'Not currently connected')
    {
        parent::__construct($message);
    }
}
